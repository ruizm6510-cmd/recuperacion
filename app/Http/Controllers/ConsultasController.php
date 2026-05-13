<?php

namespace App\Http\Controllers;

use App\Models\ArmyCorp;
use Illuminate\Http\Request;
use App\Models\Soldier;
use App\Models\Companie;
use App\Models\Quarter;
use App\Models\Service;

class ConsultasController extends Controller

{
    /* public function consultas(){
        $solder = Soldier::find(2);
        return $solder->companie;
}
      
    public function consultas(){
        $compa = Companie::find(2);
        return $compa->soldiers;
    }
    
     public function consultas(){
        $solder = Soldier::find(3);
        return $solder->quarter;
    }

       public function consultas(){
        $solder = Soldier::find(4);
        return $solder->army_corp;

        public function consultas(){
        $solder = Quarter::find(2);
        return $solder->soldiers;
   
        public function consultas(){
        $solder = ArmyCorp::find(1);
        return $solder->soldiers;
    
        public function consultas(){
        $solder = Soldier::find(1);
        return $solder->services;
*/
        public function consultas(){
        $solder = Service::find(3);
        return $solder->soldiers;


}

}