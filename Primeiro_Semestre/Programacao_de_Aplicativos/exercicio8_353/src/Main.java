import java.util.*;


public class Main{
    public static void main(String[] args) {
        Scanner var = new Scanner(System.in);

        float idade;

        System.out.print ("Digite sua idade: ");
        idade = var.nextFloat();




        if (idade <= 12){
            System.out.println("Voce é uma criança");
        } else if (idade > 13 && idade < 18) {
            System.out.println("oce é um adolcente");
        }else {
            System.out.println("voce e um adulto" );
        }

    }

} 