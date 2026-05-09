<?php
class Contact {
    public $error="";
    function __construct(private $n, private $e, private $m){}
    function v(){
        if(strlen($this->n)<3) return $this->error="Short name";
        if(!filter_var($this->e,FILTER_VALIDATE_EMAIL)) return $this->error="Bad email";
        if(strlen($this->m)<10) return $this->error="Short msg";
        return true;
    }
}

$r=$er="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $c=new Contact($_POST["name"],$_POST["email"],$_POST["message"]);
    if($c->v()===true) $r="Submitted";
    else{$r="Invalid"; $er=$c->error;}
}
?>
<form method="POST">
<input name="name" placeholder="Name"><br>
<input name="email" placeholder="Email"><br>
<textarea name="message" placeholder="Message"></textarea><br>
<button>Send</button>
</form>
<p><?php echo $r."<br>".$er; ?>
</p>