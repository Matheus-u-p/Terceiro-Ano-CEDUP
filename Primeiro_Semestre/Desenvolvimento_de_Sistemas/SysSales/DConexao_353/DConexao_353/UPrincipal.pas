unit UPrincipal;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.Layouts,
  FMX.ExtCtrls, FMX.Controls.Presentation, FMX.StdCtrls;

type
  TFPrincipal = class(TForm)
    pTopo: TPanel;
    pRodape: TPanel;
    pEsquerdo: TPanel;
    pDireito: TPanel;
    pCentro: TPanel;
    pUso: TPanel;
    pPro: TPanel;
    pCli: TPanel;
    pFor: TPanel;
    pVen: TPanel;
    pCom: TPanel;
    pRel: TPanel;
    pSai: TPanel;
    cadUsuarios: TImageViewer;
    cadClientes: TImageViewer;
    cadFornecedores: TImageViewer;
    cadVendas: TImageViewer;
    cadCompras: TImageViewer;
    cadRelatórios: TImageViewer;
    cadSair: TImageViewer;
    cadProdutos: TImageViewer;
   // procedure FormShow(Sender: TObject);
    procedure cadUsuariosClick(Sender: TObject);
    procedure cadProdutosClick(Sender: TObject);
    procedure cadClientesClick(Sender: TObject);
    procedure cadFornecedoresClick(Sender: TObject);
    procedure cadSairClick(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  FPrincipal: TFPrincipal;

implementation

{$R *.fmx}

uses UCadastro, Uclientes, Ucompras, Ufornecedores, ULogin, UModulo, Uprodutos,
  Urelatorios, USplash, Uusuarios, Uvendas;

procedure TFPrincipal.cadClientesClick(Sender: TObject);
begin
Application.CreateForm(Tfclientes, fclientes);
fClientes.Show;
end;

procedure TFPrincipal.cadFornecedoresClick(Sender: TObject);
begin
Application.CreateForm(Tffornecedores, ffornecedores);
fFornecedores.Show;
end;

procedure TFPrincipal.cadProdutosClick(Sender: TObject);
begin
Application.CreateForm(Tfprodutos, fprodutos);
fprodutos.Show;
end;

procedure TFPrincipal.cadSairClick(Sender: TObject);
begin
Application.Terminate;
end;

procedure TFPrincipal.cadUsuariosClick(Sender: TObject);
begin
Application.CreateForm(Tfusuario,fusuario);
fusuario.Show;
end;

//procedure TFPrincipal.FormShow(Sender: TObject);
//begin
//If TfLogin.Create(Self).ShowModal = mrCancel
//Then Begin
//Application.Terminate;
//Exit;

{end;
end;    }

end.
