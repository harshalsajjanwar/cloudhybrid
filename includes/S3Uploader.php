<?php
/**
 * Handles uploading, retrieving, and deleting student documents in S3.
 */
require_once __DIR__ . '/../config/aws-config.php';

class S3Uploader
{
    private $s3;
    private $bucket;

    public function __construct()
    {
        $this->s3 = getS3Client();
        $this->bucket = S3_BUCKET;
    }

    /**
     * Upload a file to S3 under students/{student_id}/{filename}
     * Returns the S3 object key on success, or false on failure.
     */
    public function upload($localFilePath, $studentId, $originalFileName)
    {
        $safeName = preg_replace('/[^A-Za-z0-9_.-]/', '_', $originalFileName);
        $key = "students/{$studentId}/" . time() . "_{$safeName}";

        try {
            $this->s3->putObject([
                'Bucket'     => $this->bucket,
                'Key'        => $key,
                'SourceFile' => $localFilePath,
                'ServerSideEncryption' => 'AES256',
            ]);
            return $key;
        } catch (Exception $e) {
            error_log("S3 upload failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate a temporary (15 min) pre-signed URL so the browser can
     * download/view a private file without making the bucket public.
     */
    public function getPresignedUrl($key, $expires = '+15 minutes')
    {
        try {
            $cmd = $this->s3->getCommand('GetObject', [
                'Bucket' => $this->bucket,
                'Key'    => $key,
            ]);
            $request = $this->s3->createPresignedRequest($cmd, $expires);
            return (string) $request->getUri();
        } catch (Exception $e) {
            error_log("S3 presign failed: " . $e->getMessage());
            return null;
        }
    }

    public function delete($key)
    {
        try {
            $this->s3->deleteObject([
                'Bucket' => $this->bucket,
                'Key'    => $key,
            ]);
            return true;
        } catch (Exception $e) {
            error_log("S3 delete failed: " . $e->getMessage());
            return false;
        }
    }
}
