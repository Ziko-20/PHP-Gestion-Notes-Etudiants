


    <?php
    
    $notes = [12, 8, 15, 9, 17];


    /* Affichage */
   for($i=0;$i<count($notes);$i++){
        echo 'note est : '.$notes[$i] ;


   }

   /* la somme */
   $somme =0;

   for($i=0;$i<count($notes);$i++){

        $somme = $somme + $notes[$i] ;


   }
   echo ' la somme est : '.$somme;
/* moyenne */

   $moyenne = $somme/count($notes);

   echo ' la moyenne des notes  est : '.$moyenne;

   /* admis ou pas  */
            $pasAdmis=0;
            $admis=0;

   foreach($notes as $n){
        if($n>=10){
            echo 'Admis';
            $admis++;

        }else{
            echo 'non Admis';
            $pasAdmis++;


        }
    }

    /* max et min avec cdt*/
        $grand=0;
        $petit=$notes[0];

    foreach($notes as $n){
        if($n>$grand){
        $grand=$n;

        }
    }

    foreach($notes as $n){
        if($n<$petit){
        $petit=$n;

        }
    }

    echo 'le nbr des etudiants admis est : '.$admis ;
    echo 'le nbr des etudiants non admis est : '.$pasAdmis ;
    echo "la note maximale est : ".$grand;
    echo "la note minimale est : ".$petit;


    /* max($notes);
    min($notes); */







    ?>


