import java.util.*;

public class Main {
    public static void main(String[] args) {
        Scanner var = new Scanner(System.in);

        float n1, n2, n3, media;

        System.out.print ("Digite uma nota: ");
        n1 = var.nextFloat();

        System.out.print ("Digite outra nota: ");
        n2 = var.nextFloat();

        System.out.print ("Digite a terceira nota: ");
        n3 = var.nextFloat();

        media = (n1+n2+n3)/3;

        if(media >= 6){
            System.out.print("Aprovado com media de: " +media);
        }

        else if(media < 6 && media > 4){
            System.out.print("Recuperação com media de: " +media);
        }

        else if(media <= 4){
            System.out.print("Reprovado com media de: " +media);
        }

}}