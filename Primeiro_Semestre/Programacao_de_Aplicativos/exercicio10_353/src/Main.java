import java.util.Scanner;
public class Main {
    public static void main(String[] args) {
        Scanner var = new Scanner(System.in);
        int mes, ano;

        System.out.print("Digite o número do mês (1-12): ");
        mes = var.nextInt();

        System.out.print("Digite o ano: ");
        ano = var.nextInt();

        boolean bissexto = (ano % 4 == 0 && ano % 100 != 0) || (ano % 400 == 0);
        int dias = 0;
        switch (mes) {
            case 1: //Janeiro
            case 3: //Março
            case 5: //Maio
            case 7: //Julho
            case 8: //Agosto
            case 10: //Outubro
            case 12: //Dezembro
                dias = 31; //Meses com 31 dias
                break;
            case 4: //Abril
            case 6: //Junho
            case 9: //Setembro
            case 11: //Novembro
                dias = 30; //Meses com 30 dias
                break;
            case 2: //Fevereiro
                if (bissexto) {
                    dias = 29; //Ano bissexto
                } else {
                    dias = 28; //Ano não bissexto
                }
                break;
            default:

                System.out.println("Mês inválido!");
        }
        System.out.println("O mês " + mes + " do ano " + ano + " tem " + dias + " dias.");
    }
}