<?php
/*Given two strings, str1, and str2, where str1 contains exact one character more than str2, find the indices of the characters in str1 that can be removed to make str1 equal to str2. Return the array of indices in increasing order. If it is not possible, return the array \[-1\].

**Note:** Use 0-based indexing.

**Example**

str1 = "abdgggda"

str2 = "abdggda"

Any "g" character at positions 3, 4, or 5 can be deleted to obtain str2. Return \[3, 4, 5\].
=================================================================================================
*/
/*
 * Complete the 'getRemovableIndices' function below.
 *
 * The function is expected to return an INTEGER_ARRAY.
 * The function accepts following para
   */
   function  getRemovableIndices($str1,$str2){
   $result = array();
   $isPossible = false;
   //echo "string Length of first $str1 ".strlen($str1).PHP_EOL;
   //echo "string Length of second $str2 ".strlen($str2).PHP_EOL;

    if(strlen($str1) != strlen($str2) + 1){
        //echo " string length is not matching ".PHP_EOL;
        return $result;
    }

    //echo "string length is matching now".PHP_EOL;

    for($i = 0;$i <= strlen($str1); $i++){

       // echo $i.' '.substr($str1,0,$i).' --- '.substr($str1, $i + 1).PHP_EOL;
        $newStr = substr($str1, 0, $i) . substr($str1, $i + 1);
        //echo $newStr.PHP_EOL;

        if ($newStr === $str2) {
            $result[] = $i; 
            $isPossible = true;
        } 
    } 

    if($isPossible == false){
        $result[] = -1;
    }
    
    return $result; 
}
/* test case one 
    str1 = mmgghh 
    str2 = mfggh
 test case2 
    str1 = abdgggda
    str2 = abdggda
*/
$str1 = 'abdgggda'; //rtrim(fgets('abdgggda'), "\r\n");
$str2 = 'abdggda'; //rtrim(fgets('abdggda'), "\r\n");
//$str1 = 'mmgghh'; 
//$str2 = 'mfggh'; 

$result = getRemovableIndices($str1, $str2);

print(implode("\n", $result) . "\n");

?>
