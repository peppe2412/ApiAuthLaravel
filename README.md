# Authetication users API

Questa repository è una prova, per fare l'auteticazione utenti tramite API.
E' stato usato [Laravel](https://laravel.com/docs/12.x) v12, con il pacchetto [Sactum](https://laravel.com/docs/12.x/sanctum#main-content). Un pacchetto adatto per l'autenticazione API.

Per installare il pacchetto:
```bash
php artisan install:api
```

Sanctum ti consente di creare token API/token di accesso personali che possono essere utilizzati per autenticare le richieste API all'app.
Per iniziare ad emettere token bisogna inserire nel [Model/User](/app/Models/User.php), HasApiTokens:
![alt text](/screenshot/image.png)

Poi, per proteggere le rotte così che tutte le richieste vengano autenticate, si dovrà mettere l'autenticazione di protezione **Sactum**:
![alt text](/screenshot/image-1.png)

Poi, si può procedere a creare metodi per l'[Auth](/app/Http/Controllers/AuthController.php):
![alt text](/screenshot/image-2.png) 
