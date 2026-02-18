<?php
class ItemsController extends Controller{
    
   public function view($id=null,$name=null){
        $this->set('title',$name.' - My Todo List App');
        $this->set('todo',$this->Item->select($id));
    }
    public function viewall(){
        $this->set('title','All Items - My Todo List App');
        $this->set('todo',$this->Item->selectAll());
    }
  public function add() {
    $todo = $_POST['todo'];
    $escaped=$this->Item->escape($todo);
    $this->set('title', 'Success - My Todo List App');
    $this->set('todo', $this->Item->query("INSERT INTO items(item_name) VALUES ('$escaped')"));
}
    public function delete($id=null){
        $escaped=$this->Item->escape($id);
        $this->set('todo','Success - My Todo List App');
        $this->set('todo',$this->Item->query("delete from items where id ='$escaped'"));
    }
}