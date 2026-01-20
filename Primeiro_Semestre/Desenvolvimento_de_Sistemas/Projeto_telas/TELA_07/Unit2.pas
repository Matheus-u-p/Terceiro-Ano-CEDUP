unit Unit2;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.StdCtrls,
  FMX.Controls.Presentation, FMX.Edit, FMX.Objects, FMX.Layouts, System.ImageList,
  FMX.ImgList, FMX.ListBox;

type
  TfrmMain = class(TForm)
    pnlMain: TPanel;
    lblIdentificacao: TLabel;
    edtCodigo: TEdit;
    lblProduto: TLabel;
    lblDadosBasicos: TLabel;
    Z: TEdit;
    lblUnidade: TLabel;
    lblApresentacao: TLabel;
    edtApresentacao: TEdit;
    lblComissao: TLabel;
    edtComissao: TEdit;
    lblCodigoBarras: TLabel;
    edtCodigoBarras: TEdit;
    lblValoresVarejo: TLabel;
    edtValorCompra: TEdit;
    lblValorCompra: TLabel;
    lblCustoOp: TLabel;
    edtCustoOp: TEdit;
    lblMargemLucro: TLabel;
    edtMargemLucro: TEdit;
    lblValorVista: TLabel;
    edtValorVista: TEdit;
    lblDesconto: TLabel;
    edtDesconto: TEdit;
    lblPromocao: TLabel;
    lblPosicaoEstoque: TLabel;
    lblEstoqueMinimo: TLabel;
    edtEstoqueMinimo: TEdit;
    lblEstoqueMaximo: TLabel;
    edtEstoqueMaximo: TEdit;
    lblUltAumento: TLabel;
    edtUltAumento: TEdit;
    lblValPromocao: TLabel;
    edtValPromocao: TEdit;
    lblVhPromocao: TLabel;
    edtVhPromocao: TEdit;
    btnSalvar: TButton;
    btnCancelar: TButton;
    Edit1: TEdit;
    Label1: TLabel;
    Edit2: TEdit;
    Label2: TLabel;
    procedure FormCreate(Sender: TObject);
    procedure btnSalvarClick(Sender: TObject);
    procedure btnCancelarClick(Sender: TObject);
  private
    { Private declarations }
    procedure LimparCampos;
    procedure CarregarUnidades;
  public
    { Public declarations }
  end;

var
  frmMain: TfrmMain;

implementation

{$R *.fmx}

procedure TfrmMain.FormCreate(Sender: TObject);
begin
  CarregarUnidades;
  LimparCampos;
end;

procedure TfrmMain.CarregarUnidades;
begin
  cboUnidade.Items.Clear;
  cboUnidade.Items.Add('UN - Unidade');
  cboUnidade.Items.Add('PC - Peça');
  cboUnidade.Items.Add('KG - Quilograma');
  cboUnidade.Items.Add('LT - Litro');
  cboUnidade.Items.Add('MT - Metro');
  cboUnidade.ItemIndex := 0;
end;

procedure TfrmMain.LimparCampos;
begin
  edtCodigo.Text := '000005';
  chkMascaras.IsChecked := False;
  edtNomeReduzido.Text := '';
  cboUnidade.ItemIndex := 0;
  edtApresentacao.Text := '';
  edtComissao.Text := '0,00';
  edtCodigoBarras.Text := '';
  edtValorCompra.Text := '0,000';
  edtCustoOp.Text := '0,000';
  edtMargemLucro.Text := '0,000';
  edtValorVista.Text := '0,000';
  edtDesconto.Text := '0,00';
  chkPromocao.IsChecked := False;
  edtEstoqueMinimo.Text := '0,000';
  edtEstoqueMaximo.Text := '0,000';
  edtUltAumento.Text := '/';
  edtValPromocao.Text := '/';
  edtVhPromocao.Text := '0,000';
  chkImagens.IsChecked := False;
end;

procedure TfrmMain.btnSalvarClick(Sender: TObject);
begin
  // Aqui você implementaria a lógica para salvar os dados
  ShowMessage('Produto salvo com sucesso!');
  LimparCampos;
end;

procedure TfrmMain.btnCancelarClick(Sender: TObject);
begin
  LimparCampos;
end;

end.
