<?php

namespace App\Repository;

use App\Entity\MediaObjects;
use Cloudinary\Api\Upload\UploadApi;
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

  public function uploadFile(File $fileToUpload)
  {
    $upload = new UploadApi();
    echo '<pre>';
    echo json_encode(
      $upload->upload($fileToUpload, ['use_filename' => true]));
    echo '</pre>';
  }
}
