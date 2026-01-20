import javax.swing.*;
import java.awt.*;
import java.sql.Connection;
import java.sql.SQLException;

public class TelaSplash extends JWindow {
    public TelaSplash() {
        /* Configuração IGUAL à apostila */
        setSize(500, 400);
        setLocationRelativeTo(null);

        // Painel principal (correção: usando a variável Painel)
        JPanel Painel = new JPanel(null);
        setContentPane(Painel);
        Painel.setBackground(new Color(240, 240, 240));

        // Adicionar imagem (CORREÇÃO: Painel.add em vez de contentPane.add)
        ImageIcon background = new ImageIcon("caminho/para/imagem.jpg");
        JLabel lblBackground = new JLabel(background);
        lblBackground.setBounds(0, 0, 500, 400);
        Painel.add(lblBackground); // <<--- CORREÇÃO AQUI

        // Título (como na apostila)
        JLabel lblTitulo = new JLabel("Sistema de Cadastro", JLabel.CENTER);
        lblTitulo.setFont(new Font("Arial", Font.BOLD, 28));
        lblTitulo.setForeground(new Color(0, 80, 120));
        lblTitulo.setBounds(0, 100, 500, 40);
        Painel.add(lblTitulo);

        // Barra de progresso (igual ao PDF)
        JProgressBar progressBar = new JProgressBar();
        progressBar.setBounds(100, 250, 300, 25);
        progressBar.setIndeterminate(true);
        Painel.add(progressBar);

        setVisible(true);

        /* Thread de carregamento (exatamente como na apostila) */
        new Thread(() -> {
            try {
                TesteConexaoBD();
                Mensagens("Conectado ao banco de dados...");
                Thread.sleep(1500);

                SwingUtilities.invokeLater(() -> {
                    dispose();
                    new TelaLogin().setVisible(true); // Abre a tela de login
                });
            } catch (Exception e) {
                SwingUtilities.invokeLater(() -> {
                    JOptionPane.showMessageDialog(
                            null,
                            "Erro na inicialização:\n" + e.getMessage(),
                            "Erro Fatal!",
                            JOptionPane.ERROR_MESSAGE
                    );
                    System.exit(1);
                });
            }
        }).start();
    }

    private void TesteConexaoBD() throws Exception {
        try (Connection conn = ConexaoBD.getConexao()) {
            if (conn != null && !conn.isClosed()) {
                conn.close();
            }
        } catch (SQLException ex) {
            throw new Exception("Falha na conexão com o banco:\n" + ex.getMessage());
        }
    }

    private void Mensagens(String Mensagem) {
        SwingUtilities.invokeLater(() -> {
            // Assume que o JLabel é o segundo componente adicionado (índice 1)
            JLabel lblCarregando = (JLabel) getContentPane().getComponent(1);
            lblCarregando.setText(Mensagem);
        });
    }

    public static void main(String[] args) {
        SwingUtilities.invokeLater(TelaSplash::new);
    }
}