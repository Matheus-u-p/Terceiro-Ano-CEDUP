import javax.swing.*;
import java.awt.*;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;
import java.text.DecimalFormat;

public class Main {
    public static void main(String[] args) {
        // Criação da janela principal
        JFrame janela = new JFrame("Calculate Massa Corporal");
        janela.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        janela.setSize(350, 250);
        janela.setLayout(new BorderLayout());
        janela.getContentPane().setBackground(new Color(240, 240, 240));

        // Painel principal
        JPanel painel = new JPanel();
        painel.setLayout(new GridLayout(4, 1, 10, 10));
        painel.setBorder(BorderFactory.createEmptyBorder(15, 15, 15, 15));
        painel.setBackground(new Color(240, 240, 240));

        // Painel de entrada
        JPanel painelEntrada = new JPanel(new GridLayout(2, 2, 5, 5));
        painelEntrada.setBackground(new Color(240, 240, 240));

        JLabel lblAltura = new JLabel("Sua Altura:");
        JTextField txtAltura = new JTextField("1.70");
        txtAltura.setBorder(BorderFactory.createLineBorder(Color.GRAY));

        JLabel lblPeso = new JLabel("Seu Peso:");
        JTextField txtPeso = new JTextField("71");
        txtPeso.setBorder(BorderFactory.createLineBorder(Color.GRAY));

        painelEntrada.add(lblAltura);
        painelEntrada.add(txtAltura);
        painelEntrada.add(lblPeso);
        painelEntrada.add(txtPeso);

        // Painel de resultado
        JPanel painelResultado = new JPanel(new GridLayout(3, 1, 5, 5));
        painelResultado.setBackground(new Color(240, 240, 240));

        JLabel lblTituloResultado = new JLabel("RE SULTADO DO IMC");
        lblTituloResultado.setHorizontalAlignment(SwingConstants.CENTER);
        lblTituloResultado.setFont(new Font("Arial", Font.BOLD, 14));

        JLabel lblSeuIMC = new JLabel("SEU IMC:");
        lblSeuIMC.setHorizontalAlignment(SwingConstants.CENTER);

        JLabel lblValorIMC = new JLabel("24.567472", SwingConstants.CENTER);
        lblValorIMC.setFont(new Font("Arial", Font.BOLD, 16));
        lblValorIMC.setForeground(new Color(0, 100, 0));

        JLabel lblClassificacao = new JLabel("PESO NORMAL", SwingConstants.CENTER);
        lblClassificacao.setFont(new Font("Arial", Font.BOLD, 16));
        lblClassificacao.setForeground(new Color(0, 100, 0));

        painelResultado.add(lblTituloResultado);
        painelResultado.add(lblSeuIMC);
        painelResultado.add(lblValorIMC);
        painelResultado.add(lblClassificacao);

        // Painel de botão
        JPanel painelBotao = new JPanel();
        painelBotao.setBackground(new Color(240, 240, 240));

        JButton btnCalcular = new JButton("Calcular");
        btnCalcular.setBackground(new Color(70, 130, 180));
        btnCalcular.setForeground(Color.WHITE);

        painelBotao.add(btnCalcular);

        // Adicionando painéis ao painel principal
        painel.add(painelEntrada);
        painel.add(painelResultado);
        painel.add(painelBotao);

        // Ação do botão calcular
        btnCalcular.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                try {
                    double altura = Double.parseDouble(txtAltura.getText());
                    double peso = Double.parseDouble(txtPeso.getText());

                    double imc = peso / (altura * altura);
                    DecimalFormat df = new DecimalFormat("#.######");
                    lblValorIMC.setText(df.format(imc));

                    String classificacao;
                    Color cor;
                    if (imc < 18.5) {
                        classificacao = "ABAIXO DO PESO";
                        cor = Color.BLUE;
                    } else if (imc < 25) {
                        classificacao = "PESO NORMAL";
                        cor = new Color(0, 150, 0);
                    } else if (imc < 30) {
                        classificacao = "SOBREPESO";
                        cor = Color.ORANGE;
                    } else if (imc < 35) {
                        classificacao = "OBESIDADE GRAU I";
                        cor = Color.RED;
                    } else if (imc < 40) {
                        classificacao = "OBESIDADE GRAU II";
                        cor = Color.RED;
                    } else {
                        classificacao = "OBESIDADE GRAU III";
                        cor = Color.RED;
                    }

                    lblClassificacao.setText(classificacao);
                    lblClassificacao.setForeground(cor);
                } catch (NumberFormatException ex) {
                    JOptionPane.showMessageDialog(janela,
                            "Por favor, insira valores válidos para altura e peso.",
                            "Erro", JOptionPane.ERROR_MESSAGE);
                }
            }
        });

        // Adicionando painel à janela e exibindo
        janela.add(painel, BorderLayout.CENTER);
        janela.setLocationRelativeTo(null); // Centraliza a janela
        janela.setVisible(true);
    }
}


