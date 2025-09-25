<?php

namespace App\Loader\Adapter;

use App\Definition\Format;
use App\Exception\SourceException;
use App\Service\CacheService;
use App\Service\FilesystemService;
use App\Service\LockService;
use App\Service\LoggerService;
use App\Service\StoreService;
use App\Settings\Source\S3SourceSettings;
use AsyncAws\Core\Exception\Http\ClientException;
use AsyncAws\Core\Exception\Http\NetworkException;
use AsyncAws\S3\S3Client;
use Symfony\Component\HttpClient\CurlHttpClient;
use Symfony\Component\HttpClient\HttpOptions;

class S3Adapter extends AbstractRemoteAdapter implements LoaderInterface
{
    private S3Client $client;

    public function __construct(
        S3SourceSettings $settings,
        protected LockService $locker,
        protected StoreService $store,
        protected CacheService $cache,
        protected FilesystemService $filesystemService,
        protected LoggerService $logger,
    ) {
        $s3Options = iterator_to_array($this->configuration($settings));
        $httpOptions = new HttpOptions();

        $this->client = new S3Client(
            configuration: $s3Options,
            httpClient: new CurlHttpClient($httpOptions->toArray()),
        );
    }

    private function configuration(S3SourceSettings $settings): \Generator
    {
        yield 'debug' => true;

        if ($settings->region) {
            yield 'endpoint' => $settings->endpoint;
        }

        if ($settings->pathStyleEndpoint) {
            yield 'pathStyleEndpoint' => $settings->pathStyleEndpoint;
        }

        if ($settings->region) {
            yield 'region' => $settings->region;
        }

        if ($settings->accessKeyId) {
            yield 'accessKeyId' => $settings->accessKeyId;
        }

        if ($settings->accessKeySecret) {
            yield 'accessKeySecret' => $settings->accessKeySecret;
        }
    }

    /**
     * @param string $source
     * @return string[]
     * @throws SourceException
     */
    protected function fetch(string $source): iterable
    {
        if (!preg_match('/^s3:\/\/(?P<basket>\w+)\/(?P<key>.+)/', $source, $matches)) {
            throw new SourceException('Invalid S3 source', 400);
        }

        try {
            $object = $this->client->getObject(['Bucket' => $matches['basket'], 'Key' => $matches['key']]);

            $size = $object->getContentLength();
            $mime = $object->getContentType();
        } catch (NetworkException|ClientException $e) {
            throw new SourceException('Unreachable', 404, $e);
        }

        try {
            Format::fromMime($mime);
        } catch (\ValueError) {
            $object->cancel();
            throw new SourceException(sprintf('Unexpected mime: %s', $mime), 400);
        }

        return $object->getBody()->getChunks();
    }
}
