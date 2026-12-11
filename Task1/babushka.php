<?php
const BYE_COUNT = 3;    
const YEAR_FROM = 1897;
const YEAR_TO   = 2076;

function isBye(string $phrase): bool
{
    return preg_match('/^пока!$/ui', $phrase) === 1;
}

function isShout(string $phrase): bool
{
    return str_ends_with($phrase, '!');
}

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$byes = 0;

while (true) {
    echo '> ';
    $line = fgets(STDIN);
    if($line === false){
        echo "\n";
        break;
    }
    $phrase = trim($line);

    if(isBye($phrase)){
        $byes++;
        if ($byes >= BYE_COUNT) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        }
    } 
    else{
        $byes = 0;
    }

    if(isShout($phrase)){
        echo 'НЕТ, НИ РАЗУ С ' . random_int(YEAR_FROM, YEAR_TO) . " ГОДА!\n";
    } 
    else{
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}