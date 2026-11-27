<?php

namespace App\Form;

use App\Entity\Commande;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class CommandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $livraisons = [];
        foreach (Commande::LIVRAISONS as $code => $livraison) {
            $livraisons[$livraison['libelle']] = $code;
        }

        $builder
            ->add('nomLivraison', TextType::class, [
                'label' => 'Nom et prénom du destinataire',
                'attr' => ['autocomplete' => 'name'],
            ])
            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'attr' => ['autocomplete' => 'tel'],
            ])
            ->add('modeLivraison', ChoiceType::class, [
                'label' => 'Mode de livraison',
                'choices' => $livraisons,
                'expanded' => true,
            ])
            ->add('adresseLivraison', TextType::class, [
                'label' => 'Adresse',
                'required' => false,
                'attr' => ['autocomplete' => 'street-address'],
                'constraints' => [new Assert\NotBlank(message: 'Indiquez l’adresse de livraison.', groups: ['domicile'])],
            ])
            ->add('codePostalLivraison', TextType::class, [
                'label' => 'Code postal',
                'required' => false,
                'attr' => ['autocomplete' => 'postal-code'],
                'constraints' => [
                    new Assert\NotBlank(message: 'Indiquez le code postal.', groups: ['domicile']),
                    new Assert\Regex(pattern: '/^\d{5}$/', message: 'Le code postal doit contenir 5 chiffres.', groups: ['domicile']),
                ],
            ])
            ->add('villeLivraison', TextType::class, [
                'label' => 'Ville',
                'required' => false,
                'attr' => ['autocomplete' => 'address-level2'],
                'constraints' => [new Assert\NotBlank(message: 'Indiquez la ville.', groups: ['domicile'])],
            ])
            ->add('modePaiement', ChoiceType::class, [
                'label' => 'Paiement',
                'choices' => array_flip(Commande::PAIEMENTS),
                'expanded' => true,
            ])
            ->add('note', TextareaType::class, [
                'label' => 'Un mot pour nous (facultatif)',
                'required' => false,
                'attr' => ['rows' => 3, 'placeholder' => 'Message cadeau, consignes de livraison…'],
            ])
            ->add('enregistrerAdresse', CheckboxType::class, [
                'label' => 'Enregistrer cette adresse dans mon compte',
                'mapped' => false,
                'required' => false,
                'data' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Commande::class,
            // L'adresse n'est obligatoire que si la commande est livrée à domicile.
            'validation_groups' => static function (FormInterface $form): array {
                $commande = $form->getData();

                return $commande instanceof Commande && $commande->getModeLivraison() === 'retrait'
                    ? ['Default']
                    : ['Default', 'domicile'];
            },
        ]);
    }
}
