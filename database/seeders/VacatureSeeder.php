<?php

namespace Database\Seeders;

use App\Models\Branche;
use App\Models\Vacature;
use Illuminate\Database\Seeder;

class VacatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $horeca = Branche::where('titel', 'Horeca')->first();
        $retail = Branche::where('titel', 'Retail')->first();

        Vacature::insert([
            [
                'branche_id' => 2,
                'titel' => 'Supermarkt Vakkenvuller',
                'omschrijving' => 'Je vult de schappen aan, helpt klanten op weg en houdt je afdeling netjes. Je werkt in een gezellig team en kunt flexibel kiezen uit avond- en weekenddiensten.',
                'aantal_uur_per_week' => '8',
                'minimumleeftijd' => '15',
                'uurloon' => null,

            ],

            [
                'branche_id' => 2,
                'titel' => 'Kassamedewerker',
                'omschrijving' => 'Je rekent klanten vriendelijk en nauwkeurig af en helpt bij het inpakken en het bijvullen van de kassaproducten.',
                'aantal_uur_per_week' => '10',
                'minimumleeftijd' => '16',
                'uurloon' => '6.50',
            ],

            [
                'branche_id' => 1,
                'titel' => 'Medewerker bediening',
                'omschrijving' => 'Je neemt bestellingen op, serveert gerechten en ruimt tafels af. Ervaring is niet nodig, want we leiden je zelf op.',
                'aantal_uur_per_week' => '12',
                'minimumleeftijd' => '16',
                'uurloon' => null,
            ],
        ]);
    }
}
