<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Card;
use App\Entity\Sphere;
use App\Entity\Type;
use App\Repository\CardRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<Card>
 */
class CardType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('position')
            ->add('deck_limit')
            ->add('code')
            ->add('type', EntityType::class, ['class' => Type::class, 'choice_label' => 'name'])
            ->add('sphere', EntityType::class, ['class' => Sphere::class, 'choice_label' => 'name'])
            ->add('name')
            ->add('traits')
            ->add('text', TextareaType::class, ['required' => false])
            ->add('flavor', TextareaType::class, ['required' => false])
            ->add('cost')
            ->add('threat')
            ->add('willpower')
            ->add('attack')
            ->add('defense')
            ->add('health')
            ->add('victory')
            ->add('quest')
            ->add('is_unique', CheckboxType::class, ['required' => false])
            ->add('has_errata', CheckboxType::class, ['required' => false])
            ->add('errata_of', EntityType::class, [
                'class' => Card::class,
                'label' => 'Optional errata (FTCL) version of',
                'required' => false,
                'placeholder' => '(none: this is an original card)',
                'query_builder' => static fn (CardRepository $repository): QueryBuilder => $repository->createQueryBuilder('c')
                    ->where('c.errataOf IS NULL')
                    ->orderBy('c.name', 'ASC')
                    ->addOrderBy('c.code', 'ASC'),
                'choice_label' => static fn (Card $card): string => $card->getName().' ('.$card->getCode().')',
            ])
            ->add('file', FileType::class, ['label' => 'Image File', 'mapped' => false, 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Card::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'appbundle_cardtype';
    }
}
