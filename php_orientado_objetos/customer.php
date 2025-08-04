<?php
  //Crea una clase Customer con atributos customer_id,name,email,address.
  //Haz que el atributo name sea publico y los demas privados en la clase Customer
  class Customer{
    public $customer_id;
    private $customer_name;
    private $customer_email;
    private $customer_address;

    //Metodos get y set
    function getEmail(){  
        return $this->customer_email;
    }

    function setEmail($customer_email){
        $this->customer_email = $customer_email;    
    }

    //Metodo estatico
    public static function create(){
        return new Customer();
    }
}

  //Order con propiedades y Product con Propiedades
  class Order{
    public $order_id;
    public $customer_id;
    public $order_date;
  }

  class Product{
    public $product_id;
    public $product_name;
    public $product_category;
  }
?>