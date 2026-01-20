import javax.swing.*;
import java.awt.*;
import java.text.DecimalFormat;

public class Main extends JFrame {
    private JTextField quantidadeDolarField;
    private JTextField valorDolarField;
    private JLabel resultadoDolarParaRealLabel;
    private JLabel resultadoRealParaDolarLabel;
    private DecimalFormat df = new DecimalFormat("#,##0.00");

    public Main() {
        setTitle("CONVERSOR DOLAR");
        setSize(400, 250);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLayout(new BorderLayout(10, 10));
        setLocationRelativeTo(null);
        getContentPane().setBackground(new Color(240, 240, 240));

        // Painel de entrada de dados
        JPanel painelEntrada = new JPanel(new GridLayout(2, 2, 5, 5));
        painelEntrada.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));
        painelEntrada.setBackground(new Color(240, 240, 240));

        JLabel lblQuantidadeDolar = new JLabel("Quantidade em Dolar SU");
        quantidadeDolarField = new JTextField("200");

        JLabel lblValorDolar = new JLabel("Valor do Dolar em Real (RS)");
        valorDolarField = new JTextField("17562");

        painelEntrada.add(lblQuantidadeDolar);
        painelEntrada.add(quantidadeDolarField);
        painelEntrada.add(lblValorDolar);
        painelEntrada.add(valorDolarField);

        // Painel de resultados
        JPanel painelResultados = new JPanel(new GridLayout(1, 3, 5, 5));
        painelResultados.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));
        painelResultados.setBackground(new Color(240, 240, 240));

        JLabel lblConversao1 = new JLabel("Dolar para Real");
        resultadoDolarParaRealLabel = new JLabel("113.88225");
        resultadoDolarParaRealLabel.setFont(new Font("Arial", Font.BOLD, 12));
        resultadoDolarParaRealLabel.setForeground(new Color(0, 100, 0));

        JLabel lblConversao2 = new JLabel("Real para Dolar");
        resultadoRealParaDolarLabel = new JLabel("351.24");
        resultadoRealParaDolarLabel.setFont(new Font("Arial", Font.BOLD, 12));
        resultadoRealParaDolarLabel.setForeground(new Color(0, 100, 0));

        painelResultados.add(lblConversao1);
        painelResultados.add(resultadoDolarParaRealLabel);
        painelResultados.add(lblConversao2);
        painelResultados.add(resultadoRealParaDolarLabel);
        painelResultados.add(new JLabel()); // Espaço vazio para alinhamento

        // Botões de ação
        JPanel painelBotoes = new JPanel(new GridLayout(1, 3, 5, 5));
        JButton calcularBtn = new JButton("CALCULE");
        JButton limparBtn = new JButton("LIMPAR");
        JButton sairBtn = new JButton("SAIR");

        calcularBtn.setBackground(new Color(34, 139, 34));
        calcularBtn.setForeground(Color.WHITE);
        limparBtn.setBackground(new Color(220, 53, 69));
        limparBtn.setForeground(Color.WHITE);
        sairBtn.setBackground(new Color(108, 117, 125));
        sairBtn.setForeground(Color.WHITE);

        painelBotoes.add(calcularBtn);
        painelBotoes.add(limparBtn);
        painelBotoes.add(sairBtn);

        // Adicionando os painéis
        add(painelEntrada, BorderLayout.NORTH);
        add(painelResultados, BorderLayout.CENTER);
        add(painelBotoes, BorderLayout.SOUTH);

        // Ações dos botões
        calcularBtn.addActionListener(e -> calcular());
        limparBtn.addActionListener(e -> limparCampos());
        sairBtn.addActionListener(e -> System.exit(0));
    }

    private void calcular() {
        try {
            double quantidade = Double.parseDouble(quantidadeDolarField.getText());
            double valorDolar = Double.parseDouble(valorDolarField.getText());

            // Calcula Dólar para Real
            double dolarParaReal = quantidade * valorDolar;
            resultadoDolarParaRealLabel.setText(df.format(dolarParaReal));

            // Calcula Real para Dólar
            double realParaDolar = quantidade / valorDolar;
            resultadoRealParaDolarLabel.setText(df.format(realParaDolar));
        } catch (NumberFormatException ex) {
            JOptionPane.showMessageDialog(this, "Por favor, insira valores numéricos válidos.", "Erro", JOptionPane.ERROR_MESSAGE);
        }
    }

    private void limparCampos() {
        quantidadeDolarField.setText("");
        valorDolarField.setText("");
        resultadoDolarParaRealLabel.setText("0.00");
        resultadoRealParaDolarLabel.setText("0.00");
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(() -> {
            Main conversor = new Main();
            conversor.setVisible(true);
        });
    }
}

