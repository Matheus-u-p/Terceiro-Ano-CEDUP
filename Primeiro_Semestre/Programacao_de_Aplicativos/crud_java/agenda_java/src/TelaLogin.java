// Bibliotecas gráficas
import javax.swing.*;
import java.awt.*;
import java.awt.event.ActionEvent; // Eventos dos botões
// Para funções de Banco de Dados
import java.sql.Connection; // Para a conexão com o banco de dados
import java.sql.PreparedStatement; // Interface para instrução SQL: Pré-compilada e parametrizada
import java.sql.ResultSet; // Para Resultado do número do erro
import java.sql.SQLException; // Tratamento de erros
/*
import java.sql.*;
*/
public class TelaLogin extends JFrame
{ private JTextField txtEmail;
    private JPasswordField txtSenha;
    public TelaLogin()
    { setTitle("Login");
        setSize(400, 300);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLocationRelativeTo(null);
        JPanel Painel = new JPanel(null);
        setContentPane(Painel);
// Labels
        JLabel lblTitulo = new JLabel("Acesso ao Sistema", JLabel.CENTER); Painel.add(lblTitulo);
        lblTitulo.setFont(new Font("Arial", Font.BOLD, 20));
        lblTitulo.setBounds(0, 20, 400, 30);
        JLabel lblEmail = new JLabel("E-mail:"); Painel.add(lblEmail);
        lblEmail.setBounds(50, 70, 100, 25);
        JLabel lblSenha = new JLabel("Senha:"); Painel.add(lblSenha);
        lblSenha.setBounds(50, 120, 100, 25);
// Campos
        txtEmail = new JTextField("jucemarfcandido@gmail.com"); Painel.add(txtEmail);
        txtEmail.setBounds(150, 70, 200, 25);
        txtSenha = new JPasswordField("9876543210"); Painel.add(txtSenha);
        txtSenha.setBounds(150, 120, 200, 25);
/* Criptografia usando hash SHA-256 da senha.
=> Se existir na configuração do Banco
MessageDigest md = MessageDigest.getInstance("SHA-256");
byte[] hash = md.digest(senha.getBytes());
String senhaHash = Base64.getEncoder().encodeToString(hash);
*/
// Botões
        JButton btnLimpar = new JButton("Limpar"); Painel.add(btnLimpar);
        btnLimpar.setBounds(50, 170, 90, 30);
        btnLimpar.addActionListener(e ->
        {
            txtEmail.setText("");
            txtSenha.setText("");
        });
        JButton btnLogin = new JButton("Entrar"); Painel.add(btnLogin);
        btnLogin.setBounds(150, 170, 100, 30);
        btnLogin.addActionListener(this::verificarLogin);
        JButton btnSair = new JButton("Sair"); Painel.add(btnSair);
        btnSair.setBounds(260, 170, 90, 30);
        btnSair.addActionListener(e -> System.exit(0));
// Lembrar e-Mail
        JCheckBox chkLembrar = new JCheckBox("Lembrar e-mail");
        chkLembrar.setBounds(150, 150, 150, 20);
        Painel.add(chkLembrar);
    }
    private void verificarLogin(ActionEvent e)
    { String email = txtEmail.getText();
        String senha = new String(txtSenha.getPassword());
        if (validarCredenciais(email, senha))
        {
// Login válido - abre tela principal
            new TelaPrincipal().setVisible(true);
            dispose(); // Fecha a tela de login
        } else
        {
            JOptionPane.showMessageDialog(this,
                    "E-mail ou senha inválidos!",
                    "Erro de Login", JOptionPane.ERROR_MESSAGE);
        }
    }
    private boolean validarCredenciais(String email, String senha)
    {
        String sql = "SELECT COUNT(*) FROM usuarios WHERE email = ? AND senha = ?";
        try (Connection conn = ConexaoBD.getConexao();
             PreparedStatement stmt = conn.prepareStatement(sql))
        { stmt.setString(1, email);
            stmt.setString(2, senha);
            try (ResultSet rs = stmt.executeQuery())
            {
                if (rs.next()) { return rs.getInt(1) > 0; }
            }
        } catch (SQLException ex)
        {
            JOptionPane.showMessageDialog(this,
                    "Erro ao acessar banco de dados: "
                            + ex.getMessage(),
                    "Erro", JOptionPane.ERROR_MESSAGE);
        }
        return false;
    }
}