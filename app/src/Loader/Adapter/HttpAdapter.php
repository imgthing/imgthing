<?php

namespace App\Loader\Adapter;

use App\Definition\Format;
use App\Exception\SourceException;
use App\Service\CacheService;
use App\Service\FilesystemService;
use App\Service\LockService;
use App\Service\LoggerService;
use App\Service\StoreService;
use App\Settings\Source\HttpSourceSettings;
use Symfony\Component\HttpClient\CurlHttpClient;
use Symfony\Component\HttpClient\HttpOptions;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class HttpAdapter extends AbstractRemoteAdapter implements LoaderInterface
{
    protected HttpClientInterface $client;

    public function __construct(
        private readonly HttpSourceSettings $settings,
        protected LockService $locker,
        protected StoreService $store,
        protected CacheService $cache,
        protected FilesystemService $filesystemService,
        protected LoggerService $logger,
    ) {
        $options = new HttpOptions();

        if ($this->settings->timeout) {
            $options->setTimeout($this->settings->timeout);
        }

        $this->client = new CurlHttpClient($options->toArray());
    }


    /**
     * @param string $source
     * @return string[]
     * @throws SourceException
     */
    protected function fetch(string $source): iterable
    {
        if (!preg_match('/^https?:\/\/\S/', $source)) {
            throw new SourceException('Invalid HTTP source', 400);
        }

        try {
            $response = $this->client->request('GET', $source);
            $statusCode = $response->getStatusCode();
        } catch (TransportExceptionInterface) {
            throw new SourceException('Unreachable', 404);
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new SourceException(sprintf('Unexpected response code: %d', $statusCode), 404);
        }

        $size = (int)$response->getInfo('download_content_length');
        $mime = $response->getInfo('content_type');

        try {
            Format::fromMime($mime);
        } catch (\ValueError) {
            $response->cancel();
            throw new SourceException(sprintf('Unexpected mime: %s', $mime), 400);
        }

        try {
            foreach ($this->client->stream($response) as $chunk) {
                yield $chunk->getContent();
            }
        } catch (TransportExceptionInterface $e) {
            throw new SourceException('Error while downloading', 400, previous: $e);
        }
    }

}
