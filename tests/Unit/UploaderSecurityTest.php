<?php

namespace Tests\Unit;

use App\Helpers\Uploader;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class UploaderSecurityTest extends TestCase
{
    public function test_fileuploader_routes_require_auth_middleware(): void
    {
        $routes = Route::getRoutes();

        foreach ([
            'fileuploader/upload/{fieldname}',
            'fileuploader/s3upload/{fieldname}',
            'fileuploader/remove_temp_file',
        ] as $uri) {
            $route = collect($routes->getRoutesByMethod()['POST'] ?? [])
                ->first(fn ($r) => $r->uri() === $uri);

            $this->assertNotNull($route, "Route $uri should exist");
            $this->assertContains('auth', $route->gatherMiddleware(), "Route $uri must have auth middleware");
        }
    }

    public function test_rejects_single_php_file_upload(): void
    {
        $phpFile = UploadedFile::fake()->createWithContent('shell.php', '<?php echo "pwned"; ?>');
        $request = Request::create('/fileuploader/upload/photo', 'POST', [], [], ['file' => $phpFile]);

        $uploader = new Uploader('photo');
        $errors = $uploader->validate($request);

        $this->assertNotEmpty($errors);
    }

    public function test_rejects_array_php_file_upload(): void
    {
        $phpFile = UploadedFile::fake()->createWithContent('shell.php', '<?php echo "pwned"; ?>');
        $request = Request::create('/fileuploader/upload/photo', 'POST', [], [], ['file' => [$phpFile]]);

        $uploader = new Uploader('photo');
        $errors = $uploader->validate($request);

        $this->assertNotEmpty($errors);
    }

    public function test_rejects_php_file_disguised_with_jpeg_magic_bytes(): void
    {
        $jpegHeaderPlusPhp = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00<?php phpinfo(); ?>";
        $disguisedFile = UploadedFile::fake()->createWithContent('evil.php', $jpegHeaderPlusPhp);
        $request = Request::create('/fileuploader/upload/photo', 'POST', [], [], ['file' => $disguisedFile]);

        $uploader = new Uploader('photo');
        $errors = $uploader->validate($request);

        $this->assertNotEmpty($errors);
    }

    public function test_rejects_phtml_and_phar_extensions(): void
    {
        foreach (['shell.phtml', 'shell.phar', 'shell.php5'] as $name) {
            $file = UploadedFile::fake()->createWithContent($name, '<?php echo 1; ?>');
            $request = Request::create('/fileuploader/upload/bukti_dukung', 'POST', [], [], ['file' => $file]);

            $uploader = new Uploader('bukti_dukung');
            $errors = $uploader->validate($request);

            $this->assertNotEmpty($errors, "Expected $name to be rejected");
        }
    }

    public function test_allows_valid_image_upload(): void
    {
        $image = UploadedFile::fake()->image('valid.jpg', 100, 100);
        $request = Request::create('/fileuploader/upload/photo', 'POST', [], [], ['file' => $image]);

        $uploader = new Uploader('photo');
        $errors = $uploader->validate($request);

        $this->assertEmpty($errors);
    }
}
