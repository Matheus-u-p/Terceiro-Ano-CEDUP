import javax.swing.*;
import java.awt.*;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;
import java.text.DecimalFormat;

public class Main extends JFrame {
    private JTextField campoMilhas;
    private JLabel resultadoLabel;

    public Main() {
        // Configuração da janela principal
        setTitle("Mihas para KM");
        setSize(300, 200);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLayout(new BorderLayout(10, 10));
        setLocationRelativeTo(null);
        getContentPane().setBackground(new Color(240, 240, 240));

        // Painel superior (entrada)
        JPanel painelEntrada = new JPanel(new FlowLayout(FlowLayout.CENTER, 10, 10));
        painelEntrada.setBackground(new Color(240, 240, 240));
        JLabel labelMilhas = new JLabel("Quantas Nihas /hs");
        campoMilhas = new JTextField("1000", 10);
        painelEntrada.add(labelMilhas);
        painelEntrada.add(campoMilhas);
        add(painelEntrada, BorderLayout.NORTH);

        // Painel central (resultado)
        JPanel painelResultado = new JPanel();
        painelResultado.setLayout(new BoxLayout(painelResultado, BoxLayout.Y_AXIS));
        painelResultado.setBackground(new Color(240, 240, 240));
        painelResultado.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        JLabel tituloResultado = new JLabel("RESULTADO");
        tituloResultado.setAlignmentX(Component.CENTER_ALIGNMENT);
        tituloResultado.setFont(new Font("Arial", Font.BOLD, 14));

        resultadoLabel = new JLabel("1609 Km/h");
        resultadoLabel.setAlignmentX(Component.CENTER_ALIGNMENT);
        resultadoLabel.setFont(new Font("Arial", Font.BOLD, 16));
        resultadoLabel.setForeground(new Color(0, 100, 0));

        painelResultado.add(tituloResultado);
        painelResultado.add(Box.createVerticalStrut(10));
        painelResultado.add(resultadoLabel);
        add(painelResultado, BorderLayout.CENTER);

        // Painel inferior (botões)
        JPanel painelBotoes = new JPanel(new FlowLayout(FlowLayout.CENTER, 10, 10));
        painelBotoes.setBackground(new Color(240, 240, 240));

        JButton calcularBtn = new JButton("CALCULAR");
        calcularBtn.setBackground(new Color(70, 130, 180));
        calcularBtn.setForeground(Color.WHITE);
        calcularBtn.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                calcularConversao();
            }
        });

        JButton limparBtn = new JButton("LIMPAR");
        limparBtn.setBackground(new Color(220, 53, 69));
        limparBtn.setForeground(Color.WHITE);
        limparBtn.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                campoMilhas.setText("1000");
                resultadoLabel.setText("1609 Km/h");
            }
        });

        JButton sairBtn = new JButton("Sair");
        sairBtn.setBackground(new Color(108, 117, 125));
        sairBtn.setForeground(Color.WHITE);
        sairBtn.addActionListener(new ActionListener() {
            @Override
            public void actionPerformed(ActionEvent e) {
                System.exit(0);
            }
        });

        painelBotoes.add(calcularBtn);
        painelBotoes.add(limparBtn);
        painelBotoes.add(sairBtn);
        add(painelBotoes, BorderLayout.SOUTH);
    }

    private void calcularConversao() {
        try {
            double milhas = Double.parseDouble(campoMilhas.getText());
            double km = milhas * 1.609; // Fator de conversão
            DecimalFormat df = new DecimalFormat("#.##");
            resultadoLabel.setText(df.format(km) + " Km/h");
        } catch (NumberFormatException ex) {
            JOptionPane.showMessageDialog(this,
                    "Por favor, insira um valor numérico válido.",
                    "Erro", JOptionPane.ERROR_MESSAGE);
        }
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(new Runnable() {
            @Override
            public void run() {
                new Main().setVisible(true);
            }
        });
    }
}

