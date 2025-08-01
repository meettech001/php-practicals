//Example without DI
Class Logger{
    public function log($msg){
        ech "Logging:".$msg;
    }
}

Class User {
    private $logger;

    public function __construct(){
        $this->logger = new Logger();
    }

    public function registerUser($uname){
        $this->logger->log($uname);

    }
}

$user = new  User();
$user->registerUser("Mitesh");


Class Customer {
    private $logger;

    public function __construct(Logger $logger){
        $this->logger = $logger;
    }

    public function registerUser($uname){
        $this->logger->log($uname);
    }

}

$customer = new Customer(new Logger());
$customer->registerUser("Merchant");