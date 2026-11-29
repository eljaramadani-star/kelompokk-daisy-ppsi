<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Storage extends BaseConfig
{
    /**
     * Active storage driver: 'local' or 's3'
     */
    public string $driver = 'local';

    /**
     * Relative folder inside FCPATH (public/) when driver is 'local'
     */
    public string $localPath = 'uploads';

    /**
     * Maximum upload size in bytes (5 MB)
     */
    public int $maxFileSize = 5242880;

    /**
     * Allowed MIME types and extensions
     *
     * @var array<string, list<string>>
     */
    public array $allowedMimes = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png'  => ['png'],
        'image/webp' => ['webp'],
    ];

    /**
     * S3-compatible configuration (Cloudflare R2, AWS S3, MinIO, Supabase S3)
     */
    public string $s3Endpoint = '';
    public string $s3Region = 'auto';
    public string $s3Bucket = '';
    public string $s3AccessKey = '';
    public string $s3SecretKey = '';
    public string $s3PublicUrl = '';
    public bool $s3PathStyle = true;
    public string $s3Acl = 'public-read';

    public function __construct()
    {
        parent::__construct();

        $this->driver      = strtolower((string) env('storage.driver', $this->driver));
        $this->localPath   = trim((string) env('storage.localPath', $this->localPath), '/\\');
        $this->s3Endpoint  = rtrim((string) env('storage.s3Endpoint', $this->s3Endpoint), '/');
        $this->s3Region    = (string) env('storage.s3Region', $this->s3Region);
        $this->s3Bucket    = (string) env('storage.s3Bucket', $this->s3Bucket);
        $this->s3AccessKey = (string) env('storage.s3AccessKey', $this->s3AccessKey);
        $this->s3SecretKey = (string) env('storage.s3SecretKey', $this->s3SecretKey);
        $this->s3PublicUrl = rtrim((string) env('storage.s3PublicUrl', $this->s3PublicUrl), '/');
        $this->s3PathStyle = filter_var(env('storage.s3PathStyle', $this->s3PathStyle), FILTER_VALIDATE_BOOL);
        $this->s3Acl       = (string) env('storage.s3Acl', $this->s3Acl);
    }
}

