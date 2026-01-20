import java.util.Scanner;

public class atv7 {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        int num;

     
        do {
            System.out.print("Digite um número inteiro positivo: ");
            num = scanner.nextInt();

            if (num <= 0) {
                System.out.println("Número inválido! Digite um número positivo.");
            }
        } while (num <= 0);

        
        System.out.println("Divisores de " + num + ":");
        for (int i = 1; i <= num; i++) {
            if (num % i == 0) {
                System.out.print(i + " ");
            }
        }

        
        scanner.close();
    }
}
