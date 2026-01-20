import java.util.Scanner;

public class atv5 {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        int num, contador = 0;

        System.out.println("Digite números (digite -1 para sair):");


        while (true) {
            System.out.print("Digite um número: ");
            num = scanner.nextInt();

            if (num == -1) {
                break; 
            }

            if (num > 10) {
                contador++; 
            }
        }

    
        System.out.println("Quantidade de números maiores que 10: " + contador);

       
        scanner.close();
    }
}

