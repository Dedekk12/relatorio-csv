<?php

class CSV
{
    //função de leitura
    public static function lerArquivo(string $arquivo, bool $cabecalho = true,string  $delimitador = ",")
    {   
       //verifica se o arquivo existe
       if (!file_exists($arquivo))
            die("arquivo n existe");

       //dados das linhas do arquivo
       $dados =[];

       //abertura do aquivo 
       $csv = fopen($arquivo,"r");//Abre o arquivo no modo de "r" = leitura e retorna um indicador de arquivo;


       //condição para cabeçalho dos dados
       $cabecalhoDados = $cabecalho ? fgetcsv($csv,0,$delimitador) : []; //  adquire a primeira linha (cabeçalho) e pula as linhas subsequentes

       // Sobre fgetcsv() : https://www.php.net/manual/pt_BR/function.fgetcsv.php
       //tem como paramentro o [indicador] do arquivo, o [tamanho] dos registro e o [delimitador] e outros parametros opcionais que não são relevantes para o código
       // fegetcsv([indicador],[tamanho],[delimitador])

       while (($linha = fgetcsv($csv,0,$delimitador)) == true) // linha adquire os registros do arquivo e caso exista executa do contrário o loop para
        {
        $dados[] = $cabecalho ? array_combine($cabecalhoDados,$linha) : $linha;//caso haja cabeçalho o array_combine transforma o cabeçalho nos índices do array $dados ;insere linha no array dados; mesmo funcionamento que array_push($dados,$linha);
       }

       //fecha o arquivo
       fclose($csv);
       
        return $dados;

        /**
         * Exemplo  
        *   arquivo-csv {
        *            nome,salario,cidade
        *            Roberto Carlos,"12500,5",foz do iguaçu - PR
        *       }
        *
        *   executando... 
        *   --verifica existencia do arquivo (true) --
        *       var_dump($csv)// resource(5) of type (stream)
        *   --abre o arquivo no modo de leitura --
        *   --verifica se há cabeçalho e salva a primeira linha em cabecalhoDados--
        *   $cabecalhoDados = [nome,salario,cidade]
        *  --loop codicional em duas etapas --
        *  1 . $linha = [Roberto Carlos, "12500,5" , "foz do iguaçu - PR"]; // verifica se linha existe
        *  2.  $dados = [
        *         "nome" => "Roberto Carlos",
        *         "salario" => "12500,5",
        *         "cidade" => "foz do iguaçu - PR"
        *   ];
        *
        *  --fim do loop --
        *  retorna $dados;
         */
    }

    //função de criação
    public static function criarArquivo($arquivo,$dados,$delimitador=","){
          //Abre o arquivo
          $csv = fopen($arquivo,"w");// abertura do arquivo no modo "w" = escrita, criando o arquivo caso não exista ou limpando seu conteúdo caso exista;
          //Sobre fputcsv() : https://www.php.net/manual/en/function.fputcsv.php 
          //Funciona de maneira semelhante a fgetcsv()
          //Tem como parametro o [indicador] do arquivo, os [campos] que deseja inserir e o [delimitador], além de outros parametros menos relevantes para o contexto do código
          //fputcsv([indicador],[campos],delimitador) 

          //Criação do corpo do arquivo
          foreach ($dados as $linha) {
               fputcsv($csv,$linha,$delimitador);// insere as linhas fornecida por dados no arquivo com o delimitador
          }

          //fecha o arquivo
          fclose($csv);

          return true;

          /*
               Exemplo : $dados  =  [
                    [ "ID","Nome"],
                    [1,"Roberto"],
                    [2,"Carlos"],
                    [3,"Maria"]
               ];

               --funcionamento da função --
               --Abre/cria um arquivo com nome informado no parametro $arquivo
               $arquivo = "arquivo.csv";
               var_durmp($csv) // resource(5) of type (stream)
               --percorre os dados informados e cria as linhas do corpo do arquivo csv --
               "arquivo.csv" = 
               {
               ID,Nome
               1,Roberto
               2,Carlos
               3,Maria
               }
               --fecha o arquivo salvo como indicador em $csv --
               retorna true; indica um sucesso
          */
    }
}

