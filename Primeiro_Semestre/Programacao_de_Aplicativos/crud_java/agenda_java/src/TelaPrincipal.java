import javax.swing.*;
import java.awt.*;
import java.awt.event.ActionEvent;

public class TelaPrincipal extends JFrame {
    public TelaPrincipal() {
        setTitle("Sistema de Cadastro");
        setSize(800, 600);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLocationRelativeTo(null);

        // Barra de menu
        JMenuBar menuBar = new JMenuBar();

        // Menu Cadastro
        JMenu menuCadastro = new JMenu("Cadastro");
        JMenuItem itemUsuarios = new JMenuItem("CRUD Usuários");
        itemUsuarios.addActionListener(this::abrirCrudUsuarios);
        menuCadastro.add(itemUsuarios);

        // Menu Movimento
        JMenu menuMovimento = new JMenu("Movimento");
        JMenuItem itemOperacoes = new JMenuItem("Operações");
        menuMovimento.add(itemOperacoes);

        // Menu Relatórios
        JMenu menuRelatorios = new JMenu("Relatórios");
        JMenuItem itemGerarRelatorios = new JMenuItem("Gerar Relatórios");
        menuRelatorios.add(itemGerarRelatorios);

        // Menu Manutenção
        JMenu menuManutencao = new JMenu("Manutenção");
        JMenuItem itemConfiguracoes = new JMenuItem("Configurações");
        menuManutencao.add(itemConfiguracoes);

        // Adiciona menus à barra
        menuBar.add(menuCadastro);
        menuBar.add(menuMovimento);
        menuBar.add(menuRelatorios);
        menuBar.add(menuManutencao);

        setJMenuBar(menuBar);

        // Painel principal
        JPanel painel = new JPanel(new BorderLayout());

        // Label de boas-vindas
        JLabel lblBemVindo = new JLabel("Bem-vindo ao Sistema de Cadastro", JLabel.CENTER);
        lblBemVindo.setFont(new Font("Arial", Font.BOLD, 24));
        painel.add(lblBemVindo, BorderLayout.CENTER);

        // Rodapé
        JLabel lblRodape = new JLabel("Sistema Teste v1.0", JLabel.RIGHT);
        lblRodape.setFont(new Font("Arial", Font.ITALIC, 12));
        painel.add(lblRodape, BorderLayout.SOUTH);

        setContentPane(painel);
    }

    private void abrirCrudUsuarios(ActionEvent e) {
        new TelaCrudUsuarios().setVisible(true);
    }
}