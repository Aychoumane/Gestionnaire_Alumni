Utilisation d'un package permettant la création d'un serveur WEB incluant phpMyAdmin 
permettant l'hébergement de la BDD nommé UWAMP 

Les identifiants sont (aussi présent dans le fichier db.php): 

host = localhost
dbname = alumni_db
user = alumni_user
pass = alumni123

---------------------------------------------- 

L'utilisation d'un environnement virtuel peut être nécessaire, dans le cas où l'utilisateur possède des problèmes de versionning avec python pour exécuter le fichier generate_alumni.py. Hormis cela, il est optionnel. 

----------------------------------------------

Le fichier index.html est la page principale/ d'accueil de notre site, et permet
la visite des autres pages. 


----------------------------------------------

Afin de lancer un serveur en localhost avec php : 
php -S localhost:8000 

D'abord, il faut se situer à l'endroit où se trouve 
le fichier index.html 

Puis ouvrir sur un navigateur : 
http://localhost:8000/index.php
