import java.util.Scanner;

public class atv4 {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        int num, soma = 0;

        do {
            System.out.print("Digite um número (ou 0 para sair): ");
            num = scanner.nextInt();
            soma += num; 
        } while (num != 0);

        System.out.println("A soma de todos os números digitados é: " + soma);

      
        scanner.close();
    }
}
