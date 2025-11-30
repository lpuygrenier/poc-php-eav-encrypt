<?php

namespace App\Controller;

use App\Repository\PersonRepository;
use App\Repository\PersonAttributeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(PersonRepository $personRepository, PersonAttributeRepository $attributeRepository): Response
    {
        $persons = $personRepository->findAll();
        $attributes = $attributeRepository->findAll();

        $personData = [];
        foreach ($persons as $person) {
            $data = ['id' => $person->getId()];
            foreach ($attributes as $attribute) {
                $value = null;
                foreach ($person->getAttributeValues() as $av) {
                    if ($av->getAttribute()->getId() === $attribute->getId()) {
                        $value = $av->getValue();
                        break;
                    }
                }
                $data[$attribute->getAttributeName()] = $value;
            }
            $personData[] = $data;
        }

        return $this->render('home/index.html.twig', [
            'persons' => $personData,
            'attributes' => $attributes,
        ]);
    }
}
