<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Branche;

class BrancheSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           $branches = [
            [
                'titel' => 'Horeca',
                'omschrijving' => 'Werken in restaurants, cafés, snackbars en hotels. Je neemt bestellingen op, serveert, werkt in de keuken of maakt schoon. Het is vaak werk in de avonden en weekenden, in een druk en gezellig team. Ervaring is meestal niet nodig, want de meeste werkgevers leiden je zelf op.'
            ],

            [
                'titel' => 'Retail',
                'omschrijving' => 'Werken in winkels en supermarkten. Je vult schappen aan, helpt klanten, werkt achter de kassa of houdt de winkel netjes. Je leert omgaan met klanten en werkt nauwkeurig. Dit is een goede eerste bijbaan met flexibele werktijden.'
            ],

            [
                'titel' => 'Bezorging',
                'omschrijving' => 'Pakketten, boodschappen of maaltijden bezorgen, meestal op de fiets of scooter. Je werkt zelfstandig in je eigen buurt en kiest vaak zelf wanneer je werkt. Handig als je graag buiten bent en niet de hele dag op één plek wilt zitten.'
            ],

            [
                'titel' => 'Zorg',
                'omschrijving' => 'Werken met mensen die hulp of aandacht nodig hebben, zoals kinderen, ouderen of mensen met een beperking. Denk aan huiswerkbegeleiding, hulp bij activiteiten of ondersteuning in een zorginstelling. Je hebt geduld en inlevingsvermogen nodig, en het werk is zinvol.'
            ],

            [
                'titel' => 'Sport',
                'omschrijving' => 'Werken bij sportclubs, zwembaden, sportscholen en activiteitenaanbieders. Je geeft les, begeleidt groepen, helpt bij evenementen of ondersteunt bij het beheer van de accommodatie. Een passie voor bewegen en sportief gedrag zijn een pré.'
            ],
         ];

         Branche::insert($branches);
    }
}
