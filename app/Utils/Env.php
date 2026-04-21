
<?php
class Env{

    private static $vars=[];

    public static function load(){

        $path=__DIR__.'/../../.env';

        if(!file_exists($path)) return;

        $lines=file($path);

        foreach($lines as $line){

            if(trim($line)=='' || str_starts_with(trim($line),'#')) continue;

            list($key,$val)=explode('=',$line,2);

            self::$vars[trim($key)]=trim($val);
        }
    }

    public static function get($key){
        return self::$vars[$key] ?? null;
    }
}
?>
