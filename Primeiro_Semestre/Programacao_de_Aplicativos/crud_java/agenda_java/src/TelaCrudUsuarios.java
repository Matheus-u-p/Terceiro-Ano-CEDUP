import javax.swing.*;
import java.awt.*;
import java.awt.event.ActionEvent;
import java.sql.*;

public class TelaCrudUsuarios extends JFrame {
    private JTextField txtId, txtNome, txtEmail;
    private JPasswordField txtSenha;

    public TelaCrudUsuarios() {
        setTitle("CRUD de Usuários");
        setSize(600, 400);
        setDefaultCloseOperation(JFrame.DISPOSE_ON_CLOSE);
        setLocationRelativeTo(null);

        JPanel painel = new JPanel(null);
        setContentPane(painel);

        // Campos do formulário
        JLabel lblId = new JLabel("ID:");
        lblId.setBounds(50, 30, 100, 25);
        painel.add(lblId);

        txtId = new JTextField();
        txtId.setBounds(150, 30, 100, 25);
        txtId.setEditable(false);
        painel.add(txtId);

        JLabel lblNome = new JLabel("Nome:");
        lblNome.setBounds(50, 70, 100, 25);
        painel.add(lblNome);

        txtNome = new JTextField();
        txtNome.setBounds(150, 70, 400, 25);
        painel.add(txtNome);

        JLabel lblEmail = new JLabel("Email:");
        lblEmail.setBounds(50, 110, 100, 25);
        painel.add(lblEmail);

        txtEmail = new JTextField();
        txtEmail.setBounds(150, 110, 400, 25);
        painel.add(txtEmail);

        JLabel lblSenha = new JLabel("Senha:");
        lblSenha.setBounds(50, 150, 100, 25);
        painel.add(lblSenha);

        txtSenha = new JPasswordField();
        txtSenha.setBounds(150, 150, 400, 25);
        painel.add(txtSenha);

        // Botões de navegação
        JButton btnPrimeiro = new JButton("<<");
        btnPrimeiro.setBounds(50, 200, 50, 30);
        btnPrimeiro.addActionListener(this::navegarPrimeiro);
        painel.add(btnPrimeiro);

        JButton btnAnterior = new JButton("<");
        btnAnterior.setBounds(110, 200, 50, 30);
        btnAnterior.addActionListener(this::navegarAnterior);
        painel.add(btnAnterior);

        JButton btnProximo = new JButton(">");
        btnProximo.setBounds(170, 200, 50, 30);
        btnProximo.addActionListener(this::navegarProximo);
        painel.add(btnProximo);

        JButton btnUltimo = new JButton(">>");
        btnUltimo.setBounds(230, 200, 50, 30);
        btnUltimo.addActionListener(this::navegarUltimo);
        painel.add(btnUltimo);

        // Botões CRUD
        JButton btnInserir = new JButton("Inserir");
        btnInserir.setBounds(300, 200, 80, 30);
        btnInserir.addActionListener(this::inserirUsuario);
        painel.add(btnInserir);

        JButton btnAlterar = new JButton("Alterar");
        btnAlterar.setBounds(390, 200, 80, 30);
        btnAlterar.addActionListener(this::alterarUsuario);
        painel.add(btnAlterar);

        JButton btnDeletar = new JButton("Deletar");
        btnDeletar.setBounds(480, 200, 80, 30);
        btnDeletar.addActionListener(this::deletarUsuario);
        painel.add(btnDeletar);

        // Botões Gravar/Cancelar
        JButton btnGravar = new JButton("Gravar");
        btnGravar.setBounds(300, 240, 80, 30);
        btnGravar.addActionListener(this::gravarUsuario);
        btnGravar.setVisible(false);
        painel.add(btnGravar);

        JButton btnCancelar = new JButton("Cancelar");
        btnCancelar.setBounds(390, 240, 80, 30);
        btnCancelar.addActionListener(this::cancelarEdicao);
        btnCancelar.setVisible(false);
        painel.add(btnCancelar);

        // Carrega o primeiro registro
        navegarPrimeiro(null);
    }

    private void navegarPrimeiro(ActionEvent e) {
        carregarUsuario("SELECT * FROM usuarios ORDER BY id LIMIT 1");
    }

    private void navegarAnterior(ActionEvent e) {
        String idAtual = txtId.getText();
        if (!idAtual.isEmpty()) {
            carregarUsuario("SELECT * FROM usuarios WHERE id < " + idAtual + " ORDER BY id DESC LIMIT 1");
        }
    }

    private void navegarProximo(ActionEvent e) {
        String idAtual = txtId.getText();
        if (!idAtual.isEmpty()) {
            carregarUsuario("SELECT * FROM usuarios WHERE id > " + idAtual + " ORDER BY id LIMIT 1");
        }
    }

    private void navegarUltimo(ActionEvent e) {
        carregarUsuario("SELECT * FROM usuarios ORDER BY id DESC LIMIT 1");
    }

    private void carregarUsuario(String sql) {
        try (Connection conn = ConexaoBD.getConexao();  // Note o nome correto
             Statement stmt = conn.createStatement();
             ResultSet rs = stmt.executeQuery(sql)) {

            if (rs.next()) {
                txtId.setText(rs.getString("id"));
                txtNome.setText(rs.getString("nome"));  // Corrigido de "none" para "nome"
                txtEmail.setText(rs.getString("email"));
                txtSenha.setText(rs.getString("senha"));
            } else {
                limparCampos();
            }
        } catch (SQLException ex) {
            JOptionPane.showMessageDialog(this,
                    "Erro ao carregar usuário: " + ex.getMessage(),
                    "Erro", JOptionPane.ERROR_MESSAGE);
        }
    }

    private void inserirUsuario(ActionEvent e) {
        limparCampos();
        txtId.setText("Novo");
        habilitarEdicao();
    }

    private void alterarUsuario(ActionEvent e) {
        if (!txtId.getText().isEmpty() && !txtId.getText().equals("Novo")) {
            habilitarEdicao();
        }
    }

    private void deletarUsuario(ActionEvent e) {
        if (!txtId.getText().isEmpty() && !txtId.getText().equals("Novo")) {
            int confirm = JOptionPane.showConfirmDialog(this,
                    "Confirma a exclusão deste usuário?",
                    "Confirmar Exclusão", JOptionPane.YES_NO_OPTION);

            if (confirm == JOptionPane.YES_OPTION) {
                try (Connection conn = ConexaoBD.getConexao();
                     PreparedStatement stmt = conn.prepareStatement(
                             "DELETE FROM usuarios WHERE id = ?")) {

                    stmt.setInt(1, Integer.parseInt(txtId.getText()));
                    stmt.executeUpdate();

                    JOptionPane.showMessageDialog(this,
                            "Usuário excluído com sucesso!",
                            "Sucesso", JOptionPane.INFORMATION_MESSAGE);

                    navegarPrimeiro(null);
                } catch (SQLException ex) {
                    JOptionPane.showMessageDialog(this,
                            "Erro ao excluir usuário: " + ex.getMessage(),
                            "Erro", JOptionPane.ERROR_MESSAGE);
                }
            }
        }
    }

    private void gravarUsuario(ActionEvent e) {
        try (Connection conn = ConexaoBD.getConexao()) {
            if (txtId.getText().equals("Novo")) {
                // Inserção
                try (PreparedStatement stmt = conn.prepareStatement(
                        "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)",
                        Statement.RETURN_GENERATED_KEYS)) {

                    stmt.setString(1, txtNome.getText());
                    stmt.setString(2, txtEmail.getText());
                    stmt.setString(3, new String(txtSenha.getPassword()));

                    stmt.executeUpdate();

                    try (ResultSet rs = stmt.getGeneratedKeys()) {
                        if (rs.next()) {
                            txtId.setText(rs.getString(1));
                        }
                    }

                    JOptionPane.showMessageDialog(this,
                            "Usuário cadastrado com sucesso!",
                            "Sucesso", JOptionPane.INFORMATION_MESSAGE);
                }
            } else {
                // Atualização
                try (PreparedStatement stmt = conn.prepareStatement(
                        "UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?")) {

                    stmt.setString(1, txtNome.getText());
                    stmt.setString(2, txtEmail.getText());
                    stmt.setString(3, new String(txtSenha.getPassword()));
                    stmt.setInt(4, Integer.parseInt(txtId.getText()));

                    stmt.executeUpdate();

                    JOptionPane.showMessageDialog(this,
                            "Usuário atualizado com sucesso!",
                            "Sucesso", JOptionPane.INFORMATION_MESSAGE);
                }
            }

            desabilitarEdicao();
        } catch (SQLException ex) {
            JOptionPane.showMessageDialog(this,
                    "Erro ao salvar usuário: " + ex.getMessage(),
                    "Erro", JOptionPane.ERROR_MESSAGE);
        }
    }

    private void cancelarEdicao(ActionEvent e) {
        if (txtId.getText().equals("Novo")) {
            limparCampos();
        } else {
            navegarPrimeiro(null);
        }
        desabilitarEdicao();
    }

    private void habilitarEdicao() {
        txtNome.setEditable(true);
        txtEmail.setEditable(true);
        txtSenha.setEditable(true);

        for (Component c : getContentPane().getComponents()) {
            if (c instanceof JButton) {
                JButton btn = (JButton) c;
                String text = btn.getText();
                if (!text.equals("Gravar") && !text.equals("Cancelar")) {
                    btn.setEnabled(false);
                } else {
                    btn.setVisible(true);
                }
            }
        }
    }

    private void desabilitarEdicao() {
        txtNome.setEditable(false);
        txtEmail.setEditable(false);
        txtSenha.setEditable(false);

        for (Component c : getContentPane().getComponents()) {
            if (c instanceof JButton) {
                JButton btn = (JButton) c;
                String text = btn.getText();
                if (!text.equals("Gravar") && !text.equals("Cancelar")) {
                    btn.setEnabled(true);
                } else {
                    btn.setVisible(false);
                }
            }
        }
    }

    private void limparCampos() {
        txtId.setText("");
        txtNome.setText("");
        txtEmail.setText("");
        txtSenha.setText("");
    }
}