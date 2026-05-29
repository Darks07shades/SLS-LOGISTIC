<?php

// class calculation{
//     public $a, $b, $c;

//     function sum(){
//         $this->c=$this->a + $this->b;
//         return $this->c;
//     }

//     function sub(){
//         $this->c=$this->a - $this->b;
//         return $this->c;
//     }
// }

// $c1= new calculation();
// $c1->a=10;
// $c1->b=20;

// $c2= new calculation();
// $c2->a=20;
// $c2->b=5;

// echo "Sum value of c1 : " . $c1->sum()."\n";

// echo "sub valye of c2 : ".$c2->sub()."\n";

// echo "sub value of c1 : ".$c1->sub();


//==============================================================================================
//==============================================================================================


//Default value set krte hi ese
// class person{
//     public $name="No name";
//     public $age=0;

//     function show(){
//         echo $this->name." - ".$this->age;
//     }
// }

// $p1= new person();
// $p1->name="Harsh";
// $p1->age=21;

// $p1->show();


// class person{
//     public $name;
//     public $age;

//    function __construct($n="No name",$a=20){
//         $this->name=$n;
//         $this->age=$a;
//     }

//     function show(){
//         echo $this->name." - ".$this->age;
//     }
// }

// $p1= new person("Harsh Sharma",20);
// $p2= new person();
// $p3= new person("Ram",222);
// $p1->show();
// $p2->show();
// $p3->show();


//===================================================================
//===================================================================

// class intern{
//     public $name;
//     public $age;
//     public $salary;

//     function __construct($n,$a,$s){
//         $this->name=$n;
//         $this->age=$a;
//         $this->salary=$s;
//     }

//     function info(){
//          echo "<h3>intern detail</h3>";
//         echo "intern name: ".$this->name. "<br>";
//         echo "intern age: ".$this->age. "<br>";
//         echo "intern salary: ".$this->salary. "<br>";
//     }
// }

// class senior extends intern{
//     public $extra=1000;
//     public $ta=100;
//     public $totalsal;

//     function info(){
//         $this->totalsal = $this->salary + $this->extra + $this->ta;

//         echo "<h3>Senior detail</h3>";
//         echo "Senior name: ".$this->name. "<br>";
//         echo "Senior age: ".$this->age. "<br>";
//         echo "Senior salary ".$this->totalsal. "<br>";
//     }
// }

// $e1= new intern("Harsh",20,10000);
// $e2= new senior("Nawal bhaiya",24,25000);

// $e1->info();
// $e2->info();




//======================================================================
//======================================================================


// class base{
//     protected $name;
//     public function __construct($n){
//         $this->name=$n;
//     }
//     protected function show(){
//         echo "Your name : ".$this->name;
//     }
// }

// class derived extends base{
//   public function get(){
//         echo "Your name : ".$this->name;
//     }
// }
// $p1=new derived("asdf");
// $p1->name="Sharma";
// $p1->get();




//======================================================================
//======================================================================


// class base{
//     public $name="Parent class";
// }

// class derived extends base{
//     public $name="Child class";
// }

// $test= new derived();
// echo $test->name;



//======================================================================
//======================================================================

// abstract class parentclass{
//     public $name;

//     abstract protected function cal($a,$b);
// }

// class Childclass extends parentclass{
//     public function cal($a,$b){
//         echo "total is :";
//     }
// }

// $test= new Childclass();
// $test->cal(5,3);



//======================================================================
//======================================================================


// interface parent1{
//     function add($a,$b);
// }

// interface paretn2{
//     function sub($c,$d);
// }

// class Childclass implements parent1,paretn2{
//     public function add($a,$b){
//         echo $a+$b;
//     }

//     public function sub($c,$d){
//         echo $c-$d;
//     }
// }

// $test= new Childclass();
// $test->add(10,20);

// echo "<br>";

// $test->sub(10,5);



//======================================================================
//======================================================================

// class base{
//     public static $name="Harsh";
   

//     public function __construct($n){
//         self::$name=$n;
//     }
// }

// class derived extends base{
//      public static function show(){
//         echo parent::$name;
//     }
// }

// $test= new derived();
// $test->show();




//======================================================================
//======================================================================

// class base{
//     protected static $name="Harsh";
   
//     public function show(){
//         echo static::$name;
//     }
  
// }

// class derived extends base{
//      protected static $name="sharma";
//     }

// $test= new derived();
// $test->show();




//======================================================================
//======================================================================

// trait hello{
//     public function sayhello(){
//         echo "Hello Harsh\n";
//     }

//     public function saybye(){
//         echo "Bye Bye Harsh\n";
//     }
// }

// trait bye{
//     public function sayhi(){
//         echo "Hi Harsh again";
//     }
// }

// class A{
//     use hello;
// }
// class B{
//     use bye;
// }

// $test1= new A();
// $test1->sayhello();
// $test1->saybye();

// $test2= new B();
// $test2->sayhi();


//=================================
// trait hello{
//     protected function me(){
//         echo "hello";
//     }
// }
// class A{
//     use hello;
// }
// class B extends A{
//     public $name="New class";
//      public function callMe() {
//         $this->me();  
//     }
// }
// $test= new B();
// $test->callMe();
// echo $test->name;



//======================================================================
//======================================================================


// trait hello{
//     public function sayhello(){
//         echo "Hello from trait";
//     }
// }


// class B extends A{
//     use hello;

//     public function sayhello(){
//         echo "Hello from B class";
//     }
// }
// class A{
//     public function sayhello(){
//         echo "Hello from A class";
//     }
// }


// $test=new B();
// $test->sayhello();


//=====================================

// trait hello{
//     public function sayhello(){
//         echo "Hello from Hello trait";
//     }
// }

// trait hi{
//     public function sayhello(){
//         echo "Hello form Hi trait";
//     }
// }

// class base{
//     use hello,hi{
//         hello::sayhello insteadof hi;
//         hi::sayhello as newhello;
//     }
// }

// $test=new base();
// $test->sayhello();
// $test->newhello();


//=====================================

// trait hello{
//     private function sayhello(){
//         echo "Hello from private trait";
//     }
// }

// class base{
//     use hello{
//     hello::sayhello as public newhello;
// }
// }

// $test= new base();
// $test->newhello();




//======================================================================
//======================================================================

// class school{
//     public function getNames(student $names){
//         foreach($names->Names() as $name){
//             echo $name."<br>";
//         }
//     }
// }

// class student{
//     public function Names(){
//         return ["Harsh","Happy","Dev"];
//     }
// }

// class library{

// }
// $stu= new student();
// $sch= new school();
// $lib= new library();
// $sch->getNames($lib);




//======================================================================
//======================================================================

//name space





//======================================================================
//======================================================================

// class base{
//     public function first(){
//         echo "This is first function<br>";
//         return $this;
//     }

//     public function second(){
//         echo "this is second function<br>";
//         return $this;
//     }

//     public function third(){
//         echo "this is third";
//         return $this;
//     }
// }

// $test= new base();
// $test->first()->second()->third();



//======================================================================
//======================================================================

// class base{
//     private $name="Harsh";

//     public function __get($pro){
//         echo "You are accessing not existing or private property($pro)";
//     }
// }
// $test=new base();
// $test->name;

//===============================================

// class base{
//     private $data=["name"=>"Harsh","roll"=>"11"];

//     public function __get($key){
//         if(array_key_exists($key,$this->data)){
//             return $this->data[$key];
//         }else{
//             return "This key ($key) not exist";
//         }
//     }
// }
// $test=new base();
// echo $test->roll;




//======================================================================
//======================================================================

// class base{
//     private $name;
    
//     public function show(){
//         echo $this->name;
//     }
//     public function __set($property,$value){
//         if(property_exists($this,$property)){
//             $this->$property=$value;
//         }else{
//             echo "Propert not exist $property";
//         }
//     }
// }

// $test= new base();
// $test->name="Harsh";
// $test->show();



//======================================================================
//======================================================================

// class student{
//     private $firstname;
//     private $lastname;

//     private function setName($fname,$lname){
//         $this->firstname=$fname;
//         $this->lastname=$lname;
//     }
//     public function __call($method, $args){
//         echo "This is private or non-existing method: $method";
//     }
// }
// $test=new student();
// $test->setName("Harsh","Sharma");
// $test->personal();


//=============================================

// class sttudent{
//     private $firstname;
//     private $lastname;
//     private function setName($fname,$lname){
//         $this->firstname=$fname;
//         $this->lastname=$lname;
//     }

//     public function show(){
//         echo $this->firstname;
//         echo $this->lastname;
//     }
//     public function __call($method,$args){
//         if(method_exists($this,$method)){
//            call_user_func_array([$this,$method],$args);
//         }else{
//             echo "Method does not exist $method";
//         }
//     }
// }
// $test=new sttudent();
// $test->setName("Harsh","Sharma");
// $test->show();




//======================================================================
//======================================================================


// class student{
//     private static function hello(){
//         echo "This is static hello function";
//     }
//     public static function __callStatic($method, $args){
//         echo "This is private method: $method";
//     }
// }
// student::hello();


//================================


// class student{
//     private static function hello($name){
//         echo "Hello $name";
//     }
//     public static function __callStatic($method, $args){
//         if(method_exists(__class__,$method)){
//             call_user_func_array([__class__,$method],$args);
//         }else{
//             echo "Methood does not exist : $method";
//         }
//     }
// }

// student::hello("Harsh");


//======================================================================
//======================================================================


// class student{
//     public $cousre;
//     private $firstname;
//     private $lastname;
//     public function setName($fname,$lname){
//         $this->firstname=$fname;
//         $this->lastname=$lname;
//     }
//     public function __isset($name){
//         echo isset($this->$name);
//     }
// }
// $test=new student();
// $test->setName("Harha","hh");
// echo isset($test->firstname);


//===============================================

// class student{
//     public $course;
//     private $firstname;
//     public function setName($fname){
//         $this->firstname=$fname;
//     }
// }
// $test=new student();
// $test->course="php";
// $test->setName("php");

// echo isset($test->firstname);



//======================================================================
//======================================================================

// class student{
//     public $course="php";
//     private $firstname;
//     private $lastname;
// }
// $test=new student();
// unset($test->course);
// echo $test->course;


//=============================

// class student{
//     private $firstname;
//     private $lastname;
//     public function setName($fname,$lname){
//         $this->firstname=$fname;
//         $this->lastname=$lname;
//     }
//     public function __unset($name){
//         unset($this->$name);
// }
// }
// $test=new student();
// $test->setName("Harsh","Sharma");
// unset($test->firstname);
// print_r($test);




//======================================================================
//======================================================================

// class abc{
//     public function __tostring(){
//         return "can't print object as string of class : ".get_class($this);
//     }
// }
// $test=new abc();
// echo $test;




//======================================================================
//======================================================================


// class student{
//     public $course="php";
//     private $firstname;
//     private $lastname;
//     public function setName($fname,$lname){
//         $this->firstname=$fname;
//         $this->lastname=$lname;
//     }
//     public function __sleep(){
//         return array('firstname','lastname');
//     }

// }
// $obj=new student();
// $obj->setName("Harsh","Sharma");
// $srl=serialize($obj);
// echo $srl; 




//======================================================================
//======================================================================

// class calculation{
//     public $a,$b;

//     public function __construct($a,$b){
//         $this->a=$a;
//         $this->b=$b;
//     }
//     public function sum(){
//         echo $this->a + $this->b;
//     }
   
// }
// $obj= new calculation(10,20);
// $obj->sum();

//=====================================================
// class calculation{
//     public $a,$b;

//     public function __construct($a,$b){
//         $this->a=$a;
//         $this->b=$b;
//     }
//  public function __invoke(){
//         echo $this->a + $this->b;
//     }
// }
// $obj= new calculation(100,20);
// $obj();




//======================================================================
//======================================================================

// echo "Line number: " . __LINE__;

// echo "The full path of this file: ".__FILE__;

// echo "The full path of this folder: ".__DIR__;

//===========================================================

// echo "The full path of this function: ".__FUNCTION__;
//  function Myfunction(){
//     echo "The full path of this function: ".__FUNCTION__;
//  }
//  Myfunction();

//===========================================================

// class Myclass{
//    public  function Myfunction(){
//   return __CLASS__;
//  } 
// }
// $obj=new Myclass();
// echo "Class name is: ".$obj->Myfunction();

//===========================================================

// class Myclass{
//    public  function Myfunction(){
//   return __METHOD__;
//  } 
// }
// $obj=new Myclass();
// echo "Method name is: ".$obj->Myfunction();


//===========================================================

// namespace MyNamespace;
// class Myclass{
//     public function getNamespace(){
//         return __NAMESPACE__;
//     }
// }
// $obj=new Myclass();
// echo $obj->getNamespace();


//===========================================================

// trait MyTrait{
//     public function getTraitName(){
//         return __TRAIT__;
//     }
// }
// class Myclass{
//     use MyTrait;
// }
// $obj=new Myclass();
// echo $obj->getTraitName();



//======================================================================
//======================================================================

// class myclass{
//     function name(){
//         echo "Class name: ". get_class($this)."\n";
//     }
// }
// $obj=new myclass();
// $obj->name();


// class myclass{
//     function name(){
//     }
// }
// $obj=new myclass();
// echo get_class($obj);

//===========================================================

// class abc{
// }
// class xyz extends abc{
//     function name(){
//         echo "Parent class name: ". get_parent_class($this);
//     }
// }
// $obj=new xyz();
// $obj->name();

?>
