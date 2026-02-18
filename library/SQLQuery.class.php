<?php
class SQLQuery{
    protected $_dbHandle;
    protected $_result;
    /**
     * Connects to database 
     */
     public function connect($address,$account,$pwd,$name){
        $this->_dbHandle=@mysqli_connect($address,$account,$pwd,$name);

        if($this->_dbHandle){
                return 1;
            }else{
                return 0;
            }
    }
    
    /** Disconnetcts form db */
    public function disconnect(){
        if(@mysql_close($this->_dbHandle)){
            return 1;
        }else{
            return 0;
        }
    }
    /** select all records from table */
    public function selectAll(){
        $query='select * from `'.$this->_table.'`';
        return $this->query($query);
    }
    /** select a record by id  */
    public function select($id){
        $query='select * from `'.$this->_table.'` where `id` 
        = \''.mysqli_real_escape_string($this->_dbHandle,$id).'\'';
    	return $this->query($query,1);
    }

    public function query($query,$singleResult=0){

        $this->_result=mysqli_query($this->_dbHandle,$query);

        if(preg_match("/select/i",$query)){
            $result=array();
            $table=array();
            $field=array();
            $tempResults=array();
            $numOfFields=mysqli_num_fields($this->_result);

            for($i=0;$i<$numOfFields;++$i){
                array_push($table,mysqli_fetch_field_direct($this->_result,$i)->table);
                array_push($field,mysqli_fetch_field_direct($this->_result,$i)->name);
            }
            while($row=mysqli_fetch_row($this->_result)){
                for($i=0;$i<$numOfFields;++$i){
                    $table[$i]=trim(ucfirst($table[$i]),"s");
                    $tempResults[$table[$i]][$field[$i]]=$row[$i];
                }
                if($singleResult == 1){
                    mysqli_free_result($this->_result);
                    return $tempResults;
                }
                array_push($result,$tempResults);
            }
            mysqli_free_result($this->_result);
            return $result;
            }
    }
            public function getNumRows(){
                return mysqli_num_rows($this->_result);
            }
           public function freeResult(){
                mysqli_free_result($this->_result);
            }
            public function getError(){
                return mysqli_error($this->_dbHandle);
            }
            public function escape($value){
                return mysqli_real_escape_string($this->_dbHandle,$value);
            }
        }
    
