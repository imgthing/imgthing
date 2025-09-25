<?php

declare(strict_types=1);

namespace App;

use App\Exception\HttpException;
use App\Exception\ValueException;
use App\Router\Router;
use App\Service\FilesystemService;
use App\Service\LoggerService;
use Workerman\Protocols\Http\Request;
use Workerman\Protocols\Http\Response;
use Jcupitt\Vips;

final readonly class Kernel
{
    public function __construct(
        private LoggerService $logger,
        private Signature $signature,
        private Router $router,
        private Controller $controller,
        private FilesystemService $filesystemService,
    ) {
        Vips\Config::concurrencySet(1);
        Vips\Config::cacheSetMaxFiles(0);
    }

    public function handle(Request $request): Response
    {
        [$path] = explode('?', $request->uri(), 2);

        if (!preg_match('/^\/([\w-]{,64})\//', $path, $matches)) {
            return new Response(401, body: "Signature missing");
        }

        $signature = $matches[1];
        $path = substr($path, strlen($signature) + 1);

        if (!$this->signature->verify($signature, $path, $request)) {
            return new Response(403, body: "Invalid signature");
        }

        try {
            $requestDto = $this->router->resolve($path);
        } catch (HttpException $e) {
            return new Response($e->getCode(), body: $e->getMessage());
        } catch (ValueException $e) {
            $this->logger->error($e->getMessage(), ['path' => $path]);

            return new Response(400, body: $e->getMessage());
        }

        try {
            return $this->controller->handle($requestDto);
        } catch (\Throwable $e) {
            $this->logger->error($e->getMessage(), ['exception' => $e]);

            return new \App\Response(status: 500, body: 'Internal Server Error');
        }
    }

    public function cleanup(): void
    {
        $this->filesystemService->flush();
    }
}
