<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/CommandeVente.php';
require_once BASE_PATH . '/ventes/model/FactureClient.php';
require_once BASE_PATH . '/ventes/model/Paiement.php';
require_once BASE_PATH . '/structure/model/Stock.php';
header('Content-Type: application/json');
Auth::verifier();
if(!Auth::peutEcrire('VENTE')){ echo json_encode(['succes'=>false,'message'=>'Accès refusé']); exit; }

$data = json_decode(file_get_contents('php://input'), true);
if(empty($data['panier'])){ echo json_encode(['succes'=>false,'message'=>'Panier vide']); exit; }

try {
  $idClient = !empty($data['id_client']) ? (int)$data['id_client'] : null;
  $idUser   = Session::getId();
  $montant  = (float)$data['montant_total'];
  $remise   = (float)($data['remise']??0);

  // Créer commande vente
  $cmdModel = new CommandeVente();
  $cmdData = [
    'id_client'     => $idClient ?: 1,
    'id_utilisateur'=> $idUser,
    'date_commande' => date('Y-m-d'),
    'remise'        => $remise,
    'notes'         => 'Vente au comptant'
  ];
  $idCmd = $cmdModel->ajouter($cmdData);
  if(!$idCmd) throw new Exception('Erreur création commande');

  foreach($data['panier'] as $item){
    $cmdModel->ajouterLigne($idCmd,[
      'id_produit'   => (int)$item['id'],
      'quantite'     => (int)$item['qty'],
      'prix_unitaire'=> (float)$item['prix'],
      'tva'          => 0,
      'remise_ligne' => 0
    ]);
  }
  $cmdModel->changerStatut($idCmd,'confirmée');

  // Mettre à jour stock directement
  $stockModel = new Stock();
  foreach($data['panier'] as $item){
    $stockModel->executer2("
      UPDATE tb_stock SET quantite=quantite-\$1, date_maj=NOW()
      WHERE id_produit=\$2 AND quantite>=\$1
    ", [(int)$item['qty'], (int)$item['id']]);
  }

  // Créer facture
  $facModel = new FactureClient();
  $idFac = $facModel->ajouter([
    'id_client'        => $idClient ?: 1,
    'id_commande_vente'=> $idCmd,
    'id_utilisateur'   => $idUser,
    'date_facture'     => date('Y-m-d'),
    'montant_ht'       => round($montant/(1+0.1935),0),
    'montant_tva'      => 0,
    'montant_ttc'      => $montant,
    'notes'            => 'Vente au comptant'
  ]);

  // Enregistrer paiement
  if($idFac){
    (new Paiement())->enregistrer($idFac,$idUser,$montant,$data['mode_paiement']??'espèces','','Caisse POS');
  }

  echo json_encode(['succes'=>true,'message'=>'Vente enregistrée']);
} catch(Exception $e){
  echo json_encode(['succes'=>false,'message'=>$e->getMessage()]);
}
