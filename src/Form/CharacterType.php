<?php

namespace App\Form;

use App\Dto\CharacterDto;
use App\Enum\TouhouVersionEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/** @extends AbstractType<CharacterDto> */
class CharacterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('gameVersion', EnumType::class, [
                'class' => TouhouVersionEnum::class,
                'choice_label' => 'value',
            ])
            ->add('versions', CollectionType::class, [
                'entry_type' => VersionType::class,
                'allow_add' => true,
                'allow_delete' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CharacterDto::class,
        ]);
    }
}
