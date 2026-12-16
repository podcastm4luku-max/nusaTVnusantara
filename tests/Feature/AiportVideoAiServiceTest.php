<?php

namespace Tests\Feature;

use App\Services\AiportVideoAiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiportVideoAiServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_aiport_submit_uploads_first_frame_and_submits_img2video_payload(): void
    {
        Config::set('services.aiport.key', 'test-aiport-key');
        Config::set('services.aiport.model', 'minimax-h3-enhanced-img2video');
        Config::set('services.aiport.resolution', '720p');
        Config::set('services.aiport.base_url', 'https://aiport.id');

        Http::fake([
            'https://aiport.id/v1/image/upload' => Http::response([
                'url' => 'https://aiport.id/uploads/frame-abc.png',
            ], 200),
            'https://aiport.id/v1/video/img2video' => Http::response([
                'job_id' => 'job_12345',
                'status' => 'pending',
            ], 200),
        ]);

        // 1x1 PNG padded to > 64 bytes
        $pngDataUri = 'data:image/png;base64,' . base64_encode(str_repeat("\x89PNG\r\n\x1a\n", 12));

        $service = app(AiportVideoAiService::class);
        $res = $service->submitJob([
            'prompt' => 'Komando Distrik Militer Kodim 1504 Ambon.',
            'image_source' => $pngDataUri,
            'aspect_ratio' => '16:9',
            'duration' => '12d',
        ]);

        $this->assertTrue($res['ok']);
        $this->assertSame('aiport', $res['provider']);
        $this->assertSame('job_12345', $res['request_id']);
        $this->assertSame(12, $res['duration']);
        $this->assertSame('https://aiport.id/v1/jobs/job_12345', $res['status_url']);

        Http::assertSent(function (Request $req) {
            if ($req->url() !== 'https://aiport.id/v1/video/img2video') {
                return false;
            }

            $body = $req->data();

            return $req->hasHeader('Authorization', 'Bearer test-aiport-key')
                && ($body['model'] ?? null) === 'minimax-h3-enhanced-img2video'
                && ($body['resolution'] ?? null) === '720p'
                && ($body['duration'] ?? null) === 12
                && ($body['ratio'] ?? null) === '16:9'
                && ($body['first_frame_url'] ?? null) === 'https://aiport.id/uploads/frame-abc.png';
        });
    }

    public function test_aiport_poll_job_returns_completed_video_and_blocks_ssrf(): void
    {
        Config::set('services.aiport.key', 'test-aiport-key');
        Config::set('services.aiport.base_url', 'https://aiport.id');

        Http::fake([
            'https://aiport.id/v1/jobs/job_999' => Http::response([
                'status' => 'done',
                'result_url' => 'https://cdn.aiport.id/videos/result-999.mp4',
            ], 200),
            'https://cdn.aiport.id/videos/result-999.mp4' => Http::response('short', 404),
        ]);

        $service = app(AiportVideoAiService::class);

        $ssrf = $service->pollJob('https://evil.example.com/v1/jobs/job_999');
        $this->assertFalse($ssrf['ok']);
        $this->assertSame('FAILED', $ssrf['status']);

        $ok = $service->pollJob('https://aiport.id/v1/jobs/job_999');
        $this->assertTrue($ok['ok']);
        $this->assertSame('COMPLETED', $ok['status']);
        $this->assertSame('https://cdn.aiport.id/videos/result-999.mp4', $ok['video_url']);
    }
}
