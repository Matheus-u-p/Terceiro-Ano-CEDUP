//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53

import javax.swing.*;
import java.awt.*;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;

public class ValidadorCPFComPopup {

    //Método para validar o CPF
    public static boolean validarCPF(String cpf) {
        //Remove caracteres que não são numéricos (pontos e traços)
        cpf = cpf.replaceAll("[^0-9]", "");

        //Verifica se o CPF tem 11 dígitos e não é uma sequência repetida (ex: 111.111.111-11)
        if (cpf.length() != 11 || cpf.matches("(\\d)\\1{10}"))
            return false;

        //Cálculo do primeiro dígito verificador
        int soma1 = 0;
        for (int i = 0; i < 9; i++) {
            soma1 += (cpf.charAt(i) - '0') * (10 - i);
        }
        //Determina o valor do primeiro dígito verificador
        int digito1 = (soma1 % 11 < 2) ? 0 : 11 - (soma1 % 11);

        //Cálculo do segundo dígito verificador
        int soma2 = 0;
        for (int i = 0; i < 9; i++) {
            soma2 += (cpf.charAt(i) - '0') * (11 - i);
        }
        soma2 += digito1 * 2;  
        //Determina o valor do segundo dígito verificador
        int digito2 = (soma2 % 11 < 2) ? 0 : 11 - (soma2 % 11);

        //Verifica se os dígitos calculados são iguais aos do CPF
        return (cpf.charAt(9) - '0' == digito1) && (cpf.charAt(10) - '0' == digito2);
    }

    public static void main(String[] args) {
        //Janela principal
        JFrame frame = new JFrame("Validação de CPF");
        frame.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        frame.setSize(new Dimension(400, 200));
        frame.setLayout(new FlowLayout()); // Layout simples com fluxo de componentes

        //Label para uma instrução
        JLabel label = new JLabel("Digite o CPF (XXX.XXX.XXX-XX):");
        frame.add(label);

        //Campo de texto para entrar com o CPF
        JTextField campoCPF = new JTextField(15);
        frame.add(campoCPF);

        //Botão para validar o CPF
        JButton botaoValidar = new JButton("Validar CPF");
        frame.add(botaoValidar);

        //Ação do botão: ao clicar, valida o CPF e exibe a mensagem correspondente
        botaoValidar.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                String cpf = campoCPF.getText();

                //Exibe a mensagem de sucesso ou erro
                if (validarCPF(cpf)) {
                    JOptionPane.showMessageDialog(frame, "CPF Válido!", "Resultado", JOptionPane.INFORMATION_MESSAGE);
                } else {
                    JOptionPane.showMessageDialog(frame, "CPF Inválido!", "Erro", JOptionPane.ERROR_MESSAGE);
                }
            }
        });

        //Exibe a janela com todos os componentes
        frame.setVisible(true);
    }
}
//Matheus Uggioni Possamai
//Jeferson da Silva Benedet
//Turma: 3-53
