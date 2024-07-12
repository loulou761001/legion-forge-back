<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\MediaObjects;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Configuration\Configuration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\File\File;

/**
 * @extends ServiceEntityRepository<MediaObjects>
 */
class MediaObjectsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MediaObjects::class);
    }

    public function uploadFile(File $fileToUpload, string $type, string $folderName)
    {
        $config = Configuration::instance();
        $config->cloud->cloudName = $_ENV['CLOUDINARY_NAME'];
        $config->cloud->apiKey = $_ENV['CLOUDINARY_KEY'];
        $config->cloud->apiSecret = $_ENV['CLOUDINARY_SECRET'];
        $secureUrl = (new UploadApi($config))->upload($fileToUpload->getRealPath(), [
            'public_id_prefix' => 'legion_forge/' . $type . '/' . $folderName,
        ])['secure_url'];
        $newMedia = new MediaObjects();
        $newMedia->setType($type);
        $newMedia->setUrl($secureUrl);
        $this->save($newMedia, true);
        return $newMedia;
    }

    public function save(MediaObjects $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
