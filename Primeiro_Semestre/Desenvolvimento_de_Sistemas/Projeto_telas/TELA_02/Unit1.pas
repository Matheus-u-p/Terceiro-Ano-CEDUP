unit Unit1;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.StdCtrls,
  FMX.Controls.Presentation, FMX.Edit, FMX.Layouts, FMX.Objects, FMX.ListBox;

type
  TFormConsultaCliente = class(TForm)
    LayoutPrincipal: TLayout;
    LabelBasico: TLabel;
    LabelCodigo: TLabel;
    edtCodigo: TEdit;
    LabelCadastradoEm: TLabel;
    edtCadastradoEm: TEdit;
    LabelUltimaAlteracao: TLabel;
    edtUltimaAlteracao: TEdit;
    edtResponsavel: TEdit;
    LineSeparador: TLine;
    btnLimiteCompras: TButton;
    LabelNome: TLabel;
    edtNome: TEdit;
    LabelDataNasc: TLabel;
    edtDataNasc: TEdit;
    LabelLimiteDisp: TLabel;
    edtLimiteDisponivel: TEdit;
    LabelCPF: TLabel;
    edtCPF: TEdit;
    LabelRG: TLabel;
    edtRG: TEdit;
    LabelEndereco: TLabel;
    edtEndereco: TEdit;
    cbResidenciaPropria: TCheckBox;
    LabelTempoResidencia: TLabel;
    edtTempoResidencia: TEdit;
    LabelAnosResidencia: TLabel;
    LabelCEP: TLabel;
    edtCEP: TEdit;
    LabelBairro: TLabel;
    edtBairro: TEdit;
    LabelCidade: TLabel;
    edtCidade: TEdit;
    LabelUF: TLabel;
    cbUF: TComboBox;
    LabelTelefone: TLabel;
    edtTelefone: TEdit;
    LabelCelular: TLabel;
    edtCelular: TEdit;
    LabelEstadoCivil: TLabel;
    cbEstadoCivil: TComboBox;
    LabelPai: TLabel;
    edtPai: TEdit;
    LabelMae: TLabel;
    edtMae: TEdit;
    LabelNaturalidade: TLabel;
    edtNaturalidade: TEdit;
    LabelEmpresaTrab: TLabel;
    edtEmpresaTrab: TEdit;
    LabelCargo: TLabel;
    edtCargo: TEdit;
    LabelEnderecoTrab: TLabel;
    edtEnderecoTrab: TEdit;
    cbComprovado: TCheckBox;
    LabelBairroTrab: TLabel;
    edtBairroTrab: TEdit;
    LabelCidadeTrab: TLabel;
    edtCidadeTrab: TEdit;
    LabelUFTrab: TLabel;
    cbUFTrab: TComboBox;
    LabelTempoTrab: TLabel;
    edtTempoTrab: TEdit;
    LabelAnosTrab: TLabel;
    LabelMesesTrab: TLabel;
    edtMesesTrab: TEdit;
    LabelTelefoneTrab: TLabel;
    edtTelefoneTrab: TEdit;
    LabelRendaMensal: TLabel;
    edtRendaMensal: TEdit;
    btnRetornar: TButton;
    Label1: TLabel;
    Edit1: TEdit;
    Edit2: TEdit;
    Label2: TLabel;
    Edit3: TEdit;
    Edit4: TEdit;
    Edit5: TEdit;
    Edit6: TEdit;
    Edit7: TEdit;
    Edit8: TEdit;
    Edit9: TEdit;
    Edit10: TEdit;
    Edit11: TEdit;
    Edit12: TEdit;
    Edit13: TEdit;
    Edit14: TEdit;
    Edit15: TEdit;
    Edit16: TEdit;
    Edit17: TEdit;
    Edit18: TEdit;
    Edit19: TEdit;
    Edit20: TEdit;
    Edit21: TEdit;
    Edit22: TEdit;
    Edit23: TEdit;
    Edit24: TEdit;
    Label3: TLabel;
    Label4: TLabel;
    Label5: TLabel;
    Label6: TLabel;
    Label7: TLabel;
    Label8: TLabel;
    Label9: TLabel;
    Label10: TLabel;
    Label11: TLabel;
    Label12: TLabel;
    Label13: TLabel;
    Label14: TLabel;
    Label15: TLabel;
    Label16: TLabel;
    Label17: TLabel;
    Label18: TLabel;
    Label19: TLabel;
    Label20: TLabel;
    Label21: TLabel;
    Label22: TLabel;
    Label23: TLabel;
    procedure FormCreate(Sender: TObject);
    procedure btnRetornarClick(Sender: TObject);
    procedure btnAvalistaClick(Sender: TObject);
    procedure btnLimiteComprasClick(Sender: TObject);
  private
    { Private declarations }
    procedure CarregarDadosCliente;
  public
    { Public declarations }
  end;

var
  FormConsultaCliente: TFormConsultaCliente;

implementation

{$R *.fmx}

procedure TFormConsultaCliente.FormCreate(Sender: TObject);
begin
  // Configurações iniciais
  Caption := 'Consulta a Cliente';
  
  // Carregar dados do cliente (simulação)
  CarregarDadosCliente;
end;

procedure TFormConsultaCliente.CarregarDadosCliente;
begin
  // Simulando dados do cliente (substituir por dados reais)
  edtCodigo.Text := '000345';
  edtCadastradoEm.Text := '28/2/2005';
  edtUltimaAlteracao.Text := '26/12/07 08:39';
  edtResponsavel.Text := 'Franciele';
  
  edtNome.Text := 'Jurandi Dalabeneta';
  edtDataNasc.Text := '15/05/1980';
  edtLimiteDisponivel.Text := 'R$ 0,00';

  edtCPF.Text := '123.456.789-00';
  edtRG.Text := '1234567';
  
  edtEndereco.Text := 'Rua Henrique Schneider Jr., 165';
  cbResidenciaPropria.IsChecked := True;
  edtTempoResidencia.Text := '5';
  
  edtCEP.Text := '89227-450';
  edtBairro.Text := 'Centro';
  edtCidade.Text := 'Joinville';
  cbUF.ItemIndex := cbUF.Items.IndexOf('SC');
  
  edtTelefone.Text := '(47) 3437-1087';
  edtCelular.Text := '(47) 99999-9999';
  cbEstadoCivil.ItemIndex := 1; // Casado
  
  edtPai.Text := 'João Dalabeneta';
  edtMae.Text := 'Maria Dalabeneta';
  edtNaturalidade.Text := 'Joinville/SC';
  
  // Dados profissionais
  edtEmpresaTrab.Text := 'Empresa XYZ';
  edtCargo.Text := 'Analista de Sistemas';
  cbComprovado.IsChecked := True;
  edtEnderecoTrab.Text := 'Av. Brasil, 1000';
  edtBairroTrab.Text := 'Industrial';
  edtCidadeTrab.Text := 'Joinville';
  cbUFTrab.ItemIndex := cbUFTrab.Items.IndexOf('SC');
  edtTempoTrab.Text := '3';
  edtMesesTrab.Text := '6';
  edtTelefoneTrab.Text := '(47) 3433-4567';
  edtRendaMensal.Text := 'R$ 5.000,00';

end;

procedure TFormConsultaCliente.btnRetornarClick(Sender: TObject);
begin
  Close;
end;

procedure TFormConsultaCliente.btnAvalistaClick(Sender: TObject);
begin
  ShowMessage('Funcionalidade de Avalista será implementada aqui.');
end;

procedure TFormConsultaCliente.btnLimiteComprasClick(Sender: TObject);
begin
  ShowMessage('Funcionalidade de Limite de Compras será implementada aqui.');
end;

end.