<!DOCTYPE html>
<html lang="en">

<head>
    <title>Calculateur d'IMC</title>
    <style>
        body { font-family: Arial, sans-serif; 
               max-width: 600px; 
               margin: 50px auto; 
               padding: 20px; 
               background: #bbe6cbff
             }
        .form-group { margin-bottom: 15px; 
            }
        label { display: block; 
                margin-bottom: 5px; 
            }
        input { padding: 8px; 
                width: 100%; 
                box-sizing: border-box; 
              }
        button { background: #007bff; 
                color: white; 
                padding: 10px 20px; 
                border: none; cursor: 
                pointer; 
            }
            button:hover{
                background : #4db16eff;
            }
        .resultat { margin-top: 20px; 
                    padding: 15px; 
                    background: #f8f9fa; 
                    border-radius: 5px; 
                }
    </style>
</head>
<body>


<!--Vode PHP-->

    <?php 
    //programme 3: fonction et traitement de formulaire 

    //fonction pour calculer l'IMC

 function calculerIMC($poids, $taille){
    if($taille>0){
        $ims=$poids/($taille*$taille);
        return number_format($ims, 1);
    }
    return 0;
 }


 //Fonction pour interpreter l'imc
 function interpreterIMC($imc){
    if($imc<18.5){
        return "Insuffisance ponderale";
    }elseif($imc<25){
        return "Poids norml";
    }elseif($imc<30){
        return "Surpoids";
    }else{
        return "obesite";
    }
 }


 //treitment du formilaire

 if($_POST){
    $nom=htmlspecialchars($_POST['nom']);
    $poids=floatval($_POST['poids']);
    $taille=floatval($_POST['taille']);

    $imc=calculerIMC($poids, $taille);
    $interpretation=interpreterIMC($imc);
 }
?>


<!--- formulaire html-->

<h1>Calculateur d'IMC</h1>
<form method="POST">
    <div class="form-group">
        <label for="nom">Votre nom:</label>
        <input type="text" id="nom" name="nom" required> 
    </div>

    <div class="form-group">
        <label for="poids">poids (kg):</label>
        <input type="number" id="poids" name="poids" step="0.01" required> 
    </div>
    

        <div class="form-group">
        <label for="taille">taille (m):</label>
        <input type="number" id="taille" name="taille" step="0.0" required> 
    </div>

    <button type="submit">Calculer l'IMC</button>
</form>

<?php if(isset($imc)):?>
    <div class="resulta">
        <h2> resulta pour <?php echo $nom; ?></h2>
        <p> <strong>IMC:</strong> <?php echo $imc; ?></p>
        <p> <strong> interpreter</strong><?php echo $interpretation; ?></p>

        <h3> Echelle de reference: </h3>
            <ul>
                <li> Moins de 18,5: Insuffisance ponderale</li>
                <li> 18,5 - 24,9: Poids normal</li>
                <li> 25 - 29,9: Surpoids</li>
                <li> 30 et plus: Obesite</li>
            </u>
    </div>
    <?php endif;?>
</body>
</html>