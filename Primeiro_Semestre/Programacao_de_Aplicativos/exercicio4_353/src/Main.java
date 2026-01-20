import java.util.Scanner;

public class Main {

    public static void main(String[] args) {
        Scanner var = new Scanner(System.in);

        float salario;
        double imposto7_5, imposto15, imposto22_5, imposto27_5;

        System.out.print("Digite seu salario (Não escreva de forma arredondada): ");
        salario = var.nextFloat();


        imposto7_5 = salario * 0.075;
        imposto15 = salario * 0.15;
        imposto22_5 = salario * 0.225;
        imposto27_5 = salario * 0.275;

        if(salario <= 1903.98){
            System.out.println("Você esta isento de pagar imposto");
        }

        else if (salario > 1903.98 && salario <= 2826.65) {
            System.out.println("7.5% de imposto: "+ imposto7_5);
        }

        else if (salario > 2826.65 && salario <= 3751.05) {
            System.out.println("15% de imposto: "+ imposto15);
        }

        else if (salario > 3751.05 && salario <= 4664.68) {
            System.out.println("22.5% de imposto: "+ imposto22_5);
        }

        else if (salario > 4664.68) {
            System.out.println("27.5% de imposto: "+ imposto27_5);
        }



    }
}