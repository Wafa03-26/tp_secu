TP Injection SQL — installation locale

1) Décompresser le dossier tp_secu dans :
   C:\xampp\htdocs\

2) Démarrer Apache et MySQL dans XAMPP.

3) Ouvrir phpMyAdmin :
   http://localhost/phpmyadmin
   Puis importer le fichier database.sql.

4) Version vulnérable :
   http://localhost/tp_secu/login.php
   Login : admin
   Mot de passe : secret123

5) Avant la version sécurisée, exécuter UNE SEULE FOIS :
   http://localhost/tp_secu/init_hash.php
   Cette étape transforme les mots de passe en hashes.
   Ensuite, supprimer init_hash.php du dossier tp_secu.

6) Version sécurisée :
   http://localhost/tp_secu/login_secure.php
   Login : admin
   Mot de passe : secret123

IMPORTANT :
- Garder ce projet sur localhost pour le TP.
- login.php est volontairement vulnérable.
- Ne pas utiliser ce code pédagogique tel quel en production.
- Les fichiers CSS/JS et les CDN Bootstrap/jQuery nécessitent une connexion Internet
  pour charger les bibliothèques externes.
