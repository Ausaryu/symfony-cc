<?php

namespace App\Controller;

use App\Dto\CharacterDto;
use App\Dto\VersionDto;
use App\Entity\Character;
use App\Entity\Version;
use App\Enum\TouhouVersionEnum;
use App\Form\CharacterType;
use App\Repository\CharacterRepository;
use App\Repository\VersionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Webmozart\Assert\Assert;

#[IsGranted('ROLE_ADMIN')]
#[Route('/character')]
final class CharacterController extends AbstractController
{
    #[Route(name: 'app_character_index', methods: ['GET'])]
    public function index(CharacterRepository $characterRepository): Response
    {
        return $this->render('character/index.html.twig', [
            'characters' => $characterRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_character_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
    ): Response {
        $characterDto = new CharacterDto();
        $form = $this->createForm(CharacterType::class, $characterDto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $character = new Character();
            Assert::stringNotEmpty($characterDto->name);
            Assert::isInstanceOf($characterDto->gameVersion, TouhouVersionEnum::class);
            $character->setName($characterDto->name);
            $character->setGameVersion($characterDto->gameVersion);

            foreach ($characterDto->versions as $versionDto) {
                Assert::stringNotEmpty($versionDto->name);
                Assert::isInstanceOf($versionDto->picture, UploadedFile::class);
                $version = new Version();
                $version->setName($versionDto->name);
                $pictureName = uniqid('version_', true);
                $file = $versionDto->picture;
                $path = '/data/version/';
                $file->move($projectDir.$path, $pictureName.'.'.$file->getClientOriginalExtension());
                $version->setPicture($path.$pictureName.'.'.$file->getClientOriginalExtension());
                $entityManager->persist($version);
                $character->addVersion($version);
            }
            $entityManager->persist($character);
            $entityManager->flush();

            return $this->redirectToRoute('app_character_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('character/new.html.twig', [
            'character' => $characterDto,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_character_show', methods: ['GET'])]
    public function show(Character $character): Response
    {
        return $this->render('character/show.html.twig', [
            'character' => $character,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_character_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Character $character,
        EntityManagerInterface $entityManager,
        VersionRepository $versionRepository,
        #[Autowire('%kernel.project_dir%')] string $projectDir, ): Response
    {
        $characterDto = new CharacterDto();
        $characterDto->name = $character->getName();
        $characterDto->gameVersion = $character->getGameVersion();

        foreach ($character->getVersions() as $version) {
            $versionDto = new VersionDto();
            $versionDto->id = $version->getId();
            $versionDto->name = $version->getName();
            $characterDto->versions[] = $versionDto;
        }

        $form = $this->createForm(CharacterType::class, $characterDto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            Assert::stringNotEmpty($characterDto->name);
            $character->setName($characterDto->name);
            Assert::isInstanceOf($characterDto->gameVersion, TouhouVersionEnum::class);
            $character->setGameVersion($characterDto->gameVersion);
            $character->getVersions()->clear();

            foreach ($characterDto->versions as $versionDto) {
                Assert::stringNotEmpty($versionDto->name);

                if ($versionDto->id) {
                    $version = $versionRepository->find($versionDto->id);
                    Assert::isInstanceOf($version, Version::class);
                    $version->setName($versionDto->name);

                    if ($versionDto->picture) {
                        $pictureName = uniqid('version_', true);
                        $file = $versionDto->picture;
                        $path = '/data/version/';
                        $file->move($projectDir.$path, $pictureName.'.'.$file->getClientOriginalExtension());
                        $version->setPicture($path.$pictureName.'.'.$file->getClientOriginalExtension());
                    }
                    $character->addVersion($version);
                } else {
                    $version = new Version();
                    $version->setName($versionDto->name);
                    $pictureName = uniqid('version_', true);
                    $file = $versionDto->picture;
                    Assert::isInstanceOf($file, UploadedFile::class);
                    $path = '/data/version/';
                    $file->move($projectDir.$path, $pictureName.'.'.$file->getClientOriginalExtension());
                    $version->setPicture($path.$pictureName.'.'.$file->getClientOriginalExtension());
                    $entityManager->persist($version);
                    $character->addVersion($version);
                }
            }
            $entityManager->flush();

            return $this->redirectToRoute('app_character_edit', ['id' => $character->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('character/edit.html.twig', [
            'character' => $character,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_character_delete', methods: ['POST'])]
    public function delete(Request $request, Character $character, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$character->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($character);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_character_index', [], Response::HTTP_SEE_OTHER);
    }
}
