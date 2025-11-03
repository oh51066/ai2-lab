<?php

namespace App\Form;

use App\Entity\Measurement;
use App\Entity\Location;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MeasurementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => fn(Location $l) => $l->getCity().' ('.$l->getCountry().')',
                'placeholder' => 'Select location',
            ])
            ->add('date', DateType::class, [
                'widget' => 'single_text',
            ])
            ->add('time', TimeType::class, [
                'widget' => 'single_text',
            ])
            ->add('celsius', NumberType::class, [
                'label' => 'Temperature (°C)',
                'scale' => 2,
            ])
            ->add('pressure', NumberType::class, [
                'label' => 'Pressure (hPa)',
                'scale' => 1,
            ])
            ->add('windSpeed', NumberType::class, [
                'label' => 'Wind speed (km/h)',
                'scale' => 1,
            ])
            ->add('precipitation', NumberType::class, [
                'label' => 'Precipitation (mm)',
                'scale' => 1,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Measurement::class,
        ]);
    }
}
