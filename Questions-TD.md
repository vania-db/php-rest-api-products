Questions de synthèse


1. Quel est le rôle du fichier .htaccess ? Quelle variable PHP contient la méthode HTTP ?
Le fichier .htaccess permet de configurer le comportement du serveur Apache pour un dossier. Dans notre API, il permet notamment de réécrire les URL pour rediriger les requêtes vers le bon fichier PHP.
La variable PHP qui contient la méthode HTTP est :
$_SERVER['REQUEST_METHOD']



2. Pourquoi utilise-t-on php://input pour POST et PUT dans ce TD ?
php://input permet de récupérer les données brutes envoyées dans le corps d'une requête HTTP.
On l'utilise notamment pour lire les données JSON envoyées avec POST et PUT.
$data = json_decode(file_get_contents("php://input"), true);



3. Pourquoi prépare-t-on les requêtes SQL plutôt que de concaténer les données du client ?
Les requêtes préparées permettent de séparer le code SQL des données envoyées par le client.
Elles protègent notamment contre les injections SQL et sécurisent les échanges avec la base de données.



4. Pourquoi ne faut-il pas retourner le message détaillé d’une exception PDO au client ?
Parce que ce message peut révéler des informations sensibles sur la base de données, comme son nom, sa structure ou des informations techniques.

Il vaut mieux retourner un message général au client et conserver le détail dans les journaux d'erreurs du serveur.



5. À quoi servent les statuts 201, 204, 400, 404 et 405 ?
Statut	    Signification   	Utilisation
201	        Created	            Ressource créée avec succès
204	        No Content	        Opération réussie sans contenu à retourner
400	        Bad Request	        Requête incorrecte ou données invalides
404     	Not Found	        Ressource introuvable
405	        Method Not Allowed	Méthode HTTP non autorisée sur cette route