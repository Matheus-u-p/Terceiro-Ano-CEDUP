import java.util.Scanner;

public class atv6 {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        int num;

        
        do {
            System.out.print("Digite um número entre 1 e 50: ");
            num = scanner.nextInt();

            if (num < 1 || num > 50) {
                System.out.println("Número inválido! Tente novamente.");
            }
        } while (num < 1 || num > 50);

        
        System.out.println("Você digitou um número válido: " + num);

        
        scanner.close();
    }
}
