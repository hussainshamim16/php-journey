<?php
// ==========================================
// 1. PHP TAGS, ECHO & VARIABLES
// ==========================================

// Hello World
echo "hello";

/*
- Echo case sensitive nahi hota hai.
- Ye output browser par dikhata hai.
- Ye PHP ka ek pre-built function hai.
- Double quotes ("") aur single quotes ('') dono chalte hain.
*/

// Variables wo container (box) hote hain jisme data store hota hai, isme kisi bhi kisam ka data dala ja sakta hai.
$name = "hussain shamim";
$age = 10;
$color = "green";
echo $age;

// ==========================================
// 2. HTML IN PHP & PHP IN HTML
// ==========================================

/* Koi bhi HTML tag agar aap echo ke andar "" mein likhenge toh wo chal jayega. */
echo "<h1 style='color: red'>hello i am " . $name . "</h1>";
echo "<h1 style='color: red'>hello i am " . $name . "</h1>";
?>

<a href="#" style="color: <?php echo $color; ?>">my age <?php echo $age; ?></a>

<?php
// ==========================================
// 3. ERRORS & CONSTANTS IN PHP
// ==========================================

// PHP mein Errors display karna
/* Jab bhi PHP ka default error aata hai toh wo black screen par aata hai.
Error kya hai yeh screen par dekhne ke liye php.ini file find karni parti hai
aur wahan display_errors ko ON karna parta hai. */

// Constants in PHP: Kisi value ko store karna jo baad mein update na ho sake.
// Variable = update possible | Constant = sirf pehli dafa define hota hai.
// Constants likhne ke 2 tareeqey hain:

const ali = 'male'; // Pehla tareeqa
// const ali = 'female'; // Error dega
// ali = 'female'; // Error dega

define("classes", 19); // Dusra tareeqa
echo "<br />" . ali;
echo "<br />" . classes;

// ==========================================
// 4. DATA TYPES & VAR_DUMP()
// ==========================================

/* Data kis type ka hai, PHP mein 8 main data types hoti hain:
- string = 'atoz'
- integer = 110
- float = 10.0
- boolean = true / false
- null = variable mein koi value nahi
- array = multiple data types ek hi variable mein
- object = Object-Oriented Programming ke liye
- resource = DB connection ya external library values store karne ke liye
- var_dump() function variable ki type aur value dono batata hai. */

echo "<br />";

$userName = "abdull";
// echo var_dump($userName);

$userage = 20;
// echo var_dump($userage);

$userCash = 20.21;
// echo var_dump($userCash);

$userALive = true;
// echo var_dump($userALive);

$userPhone = null;
// echo var_dump($userPhone);

$userAccounts = ['ubl', 1200, true, 'meezan bank', 200, false];
// echo var_dump($userAccounts);

// $userData = new className();

// ==========================================
// 5. OPERATORS & CONDITIONAL STATEMENTS
// ==========================================

// Conditional Statements in PHP (if-else)
if (5 > 7) {
    echo "yes its enable";
} else {
    echo "not its disable"; // Syntax error yahan theek kiya gaya hai
}

// Increment / Decrement & Spaceship Operator (<=>)
$a = 10;
echo $a++;
echo $a;
echo ++$a;

echo "\n" . (2 <=> 2); // Spaceship operator returns -1, 0, or 1
echo "\n";

// Conditional Statement (if, elseif, else)
if (20 > 10) {
    echo "yes 20 above 10";
} elseif (10 > 211) {
    echo "yes 10 above 2";
} else {
    echo "nothing";
}

echo "\n";

// Switch Statement
$city = "islamabad";
switch ($city) {
    case "islamabad":
        echo "capital of pk";
        break;

    case "karachi":
        echo "City Of Lite";
        break;

    case "multan":
        echo "city of cent";
        break;

    default:
        echo "no city found";
        break;
}

// Logical Operators
$userClass = 12;
$userAge = 17;
$userRoll = 12;
$userEnroll = 18;

if ($userAge > $userClass && $userEnroll == 18) {
    echo "je ap ess class key liye apply kar skty hen!";
} else {
    echo "you are not eligible";
}

// ==========================================
// 6. ARRAYS, LOOPS, BREAK, CONTINUE & GOTO
// ==========================================

// Array aur foreach loop ki practice
$username = ['ali', 'Bano', 'Chodri', 'Dokra'];
foreach ($username as $user) {
    echo $user . "\n";
}

// For Loop
for ($i = 0; $i <= 10; $i++) {
    echo "For LOOP !!\n";
}

// Loop with Break
$user_need = 5;
for ($v = 0; $v <= 10; $v++) {
    echo "BREAK" . $v . "\n";
    if ($v == $user_need) {
        break;
    }
}

// Loop with Continue
$skip_value = 5;
for ($B = 0; $B <= 10; $B++) {
    if ($B == $skip_value) {
        continue;
    }
    echo "CONTINUE" . $B . "\n";
}

// Nested Loop
for ($A = 1; $A <= 3; $A++) {
    for ($B = 1; $B <= 3; $B++) {
        echo "First $A Second $B \n";
    }
}

// While Loop
$count = 1;
while ($count <= 5) {
    echo "The number is: $count <br>";
    $count++; // Increment the counter to avoid an infinite loop
}

// do-while Loop (Positive)
$count = 1;
do {
    echo "Number: $count\n";
    $count++;
} while ($count <= 5);

// do-while Loop (Negative / Decrement)
$counter = 10;
do {
    echo "Number Minus: $counter\n";
    $counter--;
} while ($counter > 0);

// goto statement
$stdName = 'ali';
$stdAge = 20;
if ($stdName == 'ali' or $stdAge == 20) {
    echo "std kei information dee jaa rhi hey ";
    goto abc;
}
echo "\nbaad ka code";
echo "\nbaad ka code";
echo "\nbaad ka code";
echo "\nbaad ka code";
echo "\n";

abc:
echo "$stdName aike acha larka hey ! wo $stdAge saal ka hey .";

// ==========================================
// 7. FUNCTIONS IN PHP
// ==========================================

// Simple with Parameterized Function
function printClass($class) {
    echo "ye sab $class my hey \n";
}

function printname($nammm, $cls) {
    echo "mera name $nammm hey \n";
    printClass($cls);
}

function htmloopp($color, $username) {
    echo "<h2 style='color: $color'>$username</h2>";
}

printname("ali", 10);
printname("Zameer", 12);
printname("kaleem", 6);

// Return Call
function username() {
    return "hussain ";
}
echo "hello Iam " . username();

// Default Parameters
function cars($carName, $carCol = "Gray") {
    echo "Car Name is $carName and Its Color Is $carCol";
}
cars("BYD");

// Nested Function
function test() {
    echo "Iam Main Fnc \n";
    function nester() {
        echo "Iam Main Nested Fnc";
    }
}
test();
nester();

// Variable Function
function FncName() {
    echo "Iam Variable Function \n";
}
$FNC = "FncName";
$FNC();

#10 basic php pre build function 
$yamaha = "car";
echo strlen($yamaha);// string kei length 3
echo "\n";
var_dump($yamaha); // variable ka data type find karney key liye
echo "\n";
echo date("d"); // day init
echo date("l"); // day words of day
echo date("m"); // month numaric of day
echo date("M"); // month words of day
echo date("Y"); // year
echo "\n";
// echo phpinfo(); // all about current php version
echo "\n";
echo is_string($yamaha); // agger hey to 1 nhi to empty
echo "\n";
echo rand(); // random value key liy
echo "\n";
echo substr($yamaha,1);
echo "\n";
echo "before";
die(); // execution rokny key liye
echo "after";


# 2 ways on difine array in php 
$userClasses = array("12th",9,10);
$users = ["alimUddin","shamimUddin","Hussain","hasnain","honain","shamim","uddin"];

#print array 
//echo $users[0]; // array hamesha 0 sey start hota hy !

#all element loop mey print karvany ka tarika 
// for($user = 0; $user<count($users); $user++){
// 	echo $users[$user];
// }

# FOREACH LOOP ARRAY KEY ANDER USE HOTI HEY
foreach ($users as $user) {
    if($user === "hasnain"){
        continue; // if hasnain per skip karvana hey 
    }
    echo "\n". $user;
    if($user === "honain"){
        break; // if honain per loop break karvana hey 
    }
}

#for each second sentex
$colors = array("red","green","blue");
foreach($colors as $color):
echo "\n". $color;
endforeach

#Associative Array
$USERR= [
	"Name" => "Hussain",
	"AGE" => 10,
	"CLASS" => 4,
];

foreach($USERR as $key => $Details):
echo $key;
endforeach

# Multidimensional Array
$CLSMates = [
	[1,"Ahad","2018","GBSS"],
	[2,"Ubaid","2019","GBSS"],
	[3,"Manib","2020","GBSS"]
];

for($q=0;$q<count($CLSMates);$q++){
	// print_r($CLSMates[$q]);
	for($w=0;$w<count($CLSMates[$q]);$w++){
		echo($CLSMates[$q][$w]."\n");
	}
}

?>
#2d Dimensional array with html table
    <table border=1>
        <thead>
            <tr>
                <td>S.N</td>
                <td>Name</td>
                <td>Join Year</td>
                <td>Scholl</td>
            </tr>
        </thead>
        <tbody>
            <?php
              
              for($e=0;$e<count($CLSMates);$e++){
                      echo '<tr>';
                    for($t=0;$t<count($CLSMates[$e]);$t++){
                        echo '<td>';
                        echo $CLSMates[$e][$t];
                        echo '</td>';
                    }       
                      echo '</tr>';
                }
              
              ?>
        </tbody>
    </table>

<?php 
#  Multidimensional Associative Array

$Sector = [
    ["UC"=>2,"Sector"=>"36/B","City"=>"Colambia","State"=>"US"],
    ["UC"=>8,"Sector"=>"37/A","City"=>"Sonata","State"=>"US"],
    ["UC"=>8,"Sector"=>"51/C","City"=>"Franklin","State"=>"US"],
];

foreach($Sector as $UC):

    foreach($UC as $key=> $U):
        echo "$key . is . $U";
        echo "</br>";
    endforeach;
    echo "</br>";
    echo "</br>";

endforeach;
foreach($Sector as $UC):

    foreach($UC as $key=> $U):
        echo "$key . is . $U";
        echo "</br>";
    endforeach;
    echo "</br>";
    echo "</br>";

endforeach;
    

