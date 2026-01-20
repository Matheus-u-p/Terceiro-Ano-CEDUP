import java.util.Scanner;

public class Main {



    public static void main(String[] args) {
        Scanner var = new Scanner(System.in);

        float numero;


        System.out.print("Digite um numero: ");
        numero = var.nextFloat();


        if(numero % 2 == 0){
            System.out.println("Seu numero é par");
        }else {
            System.out.println("Seu numero é impar");
        }

    }}