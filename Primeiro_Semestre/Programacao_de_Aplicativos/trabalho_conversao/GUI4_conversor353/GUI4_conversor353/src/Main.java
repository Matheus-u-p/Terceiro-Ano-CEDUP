import javax.swing.*;
import java.awt.*;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;

public class Main extends JFrame {
    private JTextField valorField;
    private JLabel[] quantidadeLabels;
    private int[] cedulas = {100, 50, 20, 10, 5, 2};

    // Caminho completo das imagens
    private String[] imagens = {
            "D:/trabalho_conversao/img/nota_100.jpg",
            "D:/trabalho_conversao/img/nota_50.jpg",
            "D:/trabalho_conversao/img/nota_20.jpg",
            "D:/trabalho_conversao/img/nota_10.jpg",
            "D:/trabalho_conversao/img/nota_5.jpg",
            "D:/trabalho_conversao/img/nota_2.jpg"
    };

    public Main() {
        setTitle("CAIXA ELETRÔNICA - V.001 ABB");
        setSize(500, 600);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLayout(new BorderLayout(10, 10));
        setLocationRelativeTo(null);
        getContentPane().setBackground(new Color(240, 240, 240));

        // Painel de entrada
        JPanel painelEntrada = new JPanel();
        painelEntrada.setBackground(new Color(240, 240, 240));
        painelEntrada.add(new JLabel("VALOR:  "));
        valorField = new JTextField("999", 6);
        valorField.setHorizontalAlignment(JTextField.CENTER);
        valorField.setFont(new Font("Arial", Font.BOLD, 26));
        painelEntrada.add(valorField);
        add(painelEntrada, BorderLayout.NORTH);

        // Painel das cédulas
        JPanel painelCedulas = new JPanel(new GridLayout(3, 4, 10, 10));
        painelCedulas.setBackground(new Color(240, 240, 240));
        painelCedulas.setBorder(BorderFactory.createEmptyBorder(10, 20, 10, 20));

        quantidadeLabels = new JLabel[cedulas.length];
        int[] valoresIniciais = {9, 1, 2, 0, 1, 4};

        for (int i = 0; i < cedulas.length; i++) {
            ImageIcon imgIcon = new ImageIcon(imagens[i]);
            Image scaledImage = imgIcon.getImage().getScaledInstance(150, 50, Image.SCALE_SMOOTH);
            JLabel imgLabel = new JLabel(new ImageIcon(scaledImage));
            painelCedulas.add(imgLabel);

            quantidadeLabels[i] = new JLabel(String.valueOf(valoresIniciais[i]), SwingConstants.CENTER);
            quantidadeLabels[i].setFont(new Font("Arial", Font.BOLD, 26));
            quantidadeLabels[i].setForeground(Color.BLUE);
            painelCedulas.add(quantidadeLabels[i]);
        }

        add(painelCedulas, BorderLayout.CENTER);

        // Painel dos botões
        JPanel painelBotoes = new JPanel(new FlowLayout(FlowLayout.CENTER, 10, 10));
        painelBotoes.setBackground(new Color(240, 240, 240));

        JButton calcularBtn = new JButton("CALCULAR NOTAS");
        calcularBtn.setBackground(new Color(70, 130, 180));
        calcularBtn.setForeground(Color.WHITE);
        calcularBtn.addActionListener(e -> calcularCedulas());

        JButton limparBtn = new JButton("LIMPAR");
        limparBtn.setBackground(new Color(220, 53, 69));
        limparBtn.setForeground(Color.WHITE);
        limparBtn.addActionListener(e -> {
            valorField.setText("999");
            int[] valores = {9, 1, 2, 0, 1, 4};
            for (int i = 0; i < valores.length; i++) {
                quantidadeLabels[i].setText(String.valueOf(valores[i]));
            }
        });

        JButton sairBtn = new JButton("SAIR");
        sairBtn.setBackground(new Color(108, 117, 125));
        sairBtn.setForeground(Color.WHITE);
        sairBtn.addActionListener(e -> System.exit(0));

        painelBotoes.add(calcularBtn);
        painelBotoes.add(limparBtn);
        painelBotoes.add(sairBtn);

        add(painelBotoes, BorderLayout.SOUTH);
    }

    private void calcularCedulas() {
        try {
            int valor = Integer.parseInt(valorField.getText());
            int resto = valor;

            for (int i = 0; i < cedulas.length; i++) {
                int qtd = resto / cedulas[i];
                quantidadeLabels[i].setText(String.valueOf(qtd));
                resto %= cedulas[i];
            }
        } catch (NumberFormatException ex) {
            JOptionPane.showMessageDialog(this,
                    "Por favor, insira um valor numérico válido.",
                    "Erro", JOptionPane.ERROR_MESSAGE);
        }
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> new Main().setVisible(true));
    }
}