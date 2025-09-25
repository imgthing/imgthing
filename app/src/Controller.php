<?php

namespace App;

use App\Data\RequestDto;
use App\Exception\SourceException;
use App\Loader\Loader;
use App\Processing\Info\InfoService;
use App\Processing\Transform\TransformService;
use App\Service\LoggerService;

readonly class Controller
{
    public function __construct(
        private Loader $loader,
        private LoggerService $logger,
        private TransformService $transformService,
        private InfoService $infoService,
    ) {}

    public function handle(
        RequestDto $request,
    ): Response {
        try {
            $source = $this->loader->load($request->source);
        } catch (SourceException $e) {
            $this->logger->debug($e->getMessage(), ['source' => $request->source]);

            return new Response(status: $e->getCode(), body: $e->getMessage());
        }

        if ($request->transformOptions) {
            $source = $this->transformService->transform($source, $request->transformOptions);
        }

        if ($request->infoOptions) {
            $data = $this->infoService->getInfo($source, $request->infoOptions);

            return new Response(
                200,
                [
                    'Content-Type' => 'application/json',
                ],
                json_encode($data),
            );
        }

        return new Response()->withFile($source);
    }
}
