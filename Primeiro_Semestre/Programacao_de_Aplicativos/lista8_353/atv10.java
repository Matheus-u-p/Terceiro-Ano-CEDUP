import java.util.Scanner;

public class atv10 {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);

       
        System.out.print("Digite o número de linhas para o triângulo: ");
        int linhas = scanner.nextInt();

      
        for (int i = 1; i <= linhas; i++) {
   
            for (int j = 1; j <= i; j++) {
                System.out.print("*");
            }
          
            System.out.println();
        }

        scanner.close();
    }
}
