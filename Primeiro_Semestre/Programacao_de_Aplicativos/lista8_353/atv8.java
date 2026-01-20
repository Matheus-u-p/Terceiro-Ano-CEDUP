public class atv8 {
    public static void main(String[] args) {
        int soma = 0;

        // Laço para percorrer os números de 1 a 50
        for (int i = 1; i <= 50; i++) {
            if (i % 2 != 0) {  // Verifica se o número é ímpar
                soma += i;  // Adiciona o número ímpar à soma
            }
        }

        // Exibe o resultado da soma
        System.out.println("A soma dos números ímpares entre 1 e 50 é: " + soma);
    }
}

