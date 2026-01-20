import java.util.Scanner;

public class Main {



    public static void main(String[] args) {
        Scanner var = new Scanner(System.in);

        float n1, n2, n3;


        System.out.print("Digite um numero: ");
        n1 = var.nextFloat();
        System.out.print("Digite um numero: ");
        n2 = var.nextFloat();
        System.out.print("Digite um numero: ");
        n3 = var.nextFloat();

        if(n1 > n2 && n1 > n3 ){
            System.out.println("o maior numero é : " + n1);
        } else if (n2 > n1 && n2 > n3) {
            System.out.println("o maior numero é :" + n2);
        }else {
            System.out.println("O maior numero é :" +n3);
        }
    }
}
