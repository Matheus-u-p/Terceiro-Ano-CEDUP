import java.util.Scanner;

public class Main {



        public static void main(String[] args) {
            Scanner var = new Scanner(System.in);

            float idade;


            System.out.print("Digite sua idade: ");
            idade = var.nextFloat();


    if(idade > 16){
        System.out.println("Você já pode votar");
    }else {
        System.out.println("É necessario ter 16 anos para votar, sua idade: " +idade);
    }

        }}