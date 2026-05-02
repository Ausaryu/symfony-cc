<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\Attribute\Route;

class PictureController extends AbstractController
{
    #[Route('/picture/{path}', name: 'app_picture', requirements: ['path' => '.+'], methods: ['GET'])]
    public function picture(
        string $path,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ) {
        $file = new File($projectDir.DIRECTORY_SEPARATOR.$path);
        return $this->file($file);
    }
}
