import java.util.Scanner;

public class Main {
    public static void main(String[] args) {
        Scanner leia = new Scanner(System.in);
        
        double valor;
        System.out.println("Informe o valor:");
        valor = leia.nextDouble();

        int cedula100 = 0, cedula50 = 0, cedula20 = 0, cedula10 = 0;

        if (valor >= 10) {
            cedula100 = (int) (valor / 100);
            valor %= 100;

            cedula50 = (int) (valor / 50);
            valor %= 50;

            cedula20 = (int) (valor / 20);
            valor %= 20;

            cedula10 = (int) (valor / 10);
            valor %= 10;
        }

        System.out.println("Cédulas a serem distribuídas:");

        System.out.println("R$ 100: " + cedula100);

        System.out.println("R$ 50: " + cedula50);

        System.out.println("R$ 20: " + cedula20);

        System.out.println("R$ 10: " + cedula10);

    }
}