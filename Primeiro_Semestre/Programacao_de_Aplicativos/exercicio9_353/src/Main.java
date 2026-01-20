import java.util.*;

public class Main{
    public static void main(String[] args) {
        Scanner var = new Scanner(System.in);

        float temp;
        double far, cel;
        int grau;

        System.out.println ("Temperatura: ");
        temp = var.nextFloat();

        System.out.println("transformar em Fahrenheit (1) ou Celsius (2)");
        grau = var.nextInt();

        far = temp * 1.8 + 32;

        cel = (temp - 30)/2;

        if(grau == 1){
            System.out.println(temp+"C° -->"+far+"F°");
        }

        else if(grau == 2){
            System.out.println(temp+"F° -->"+cel+"C°");
        }


    }

}
