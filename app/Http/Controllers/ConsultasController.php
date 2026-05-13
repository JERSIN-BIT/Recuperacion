<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Quarter;
use App\Models\Army_corp;
use App\Models\Soldier;
use App\Models\Service;


class ConsultasController extends Controller
{
    

    Public function Soldier (){

        $soldier = Soldier::find(1);

        return $soldier;

    }


    // Public function Army_corp (){

    //     $army_corp = Army_corp::find(1);

    //     return $army_corp;

    // }

    // Public function Service (){

    //     $service = Service::find(1);

    //     return $service;

    // }

        // Public function Quarter (){

    //     $quarter = Quarter::find(1);

    //     return $quarter;

    // }

    // Public function Company (){

    //     $company = Company::find(1);

    //     return $company;

    // }

    // Public function SoldierService (){

    //     $soldierservice = SoldierService::find(1);

    //     return $team->soldierservice;

    // }


}
