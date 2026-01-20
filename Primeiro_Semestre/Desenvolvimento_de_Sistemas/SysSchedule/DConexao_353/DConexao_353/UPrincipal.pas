unit UPrincipal;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.Layouts,
  FMX.ExtCtrls, FMX.Controls.Presentation, FMX.StdCtrls, FMX.ListView.Types,
  FMX.ListView.Appearances, FMX.ListView.Adapters.Base, FMX.ListView;

type
  TFPrincipal = class(TForm)
    pTopo: TPanel;
    pRodape: TPanel;
    pEsquerdo: TPanel;
    pDireito: TPanel;
    pCentro: TPanel;
    pUso: TPanel;
    pSai: TPanel;
    cadUsuarios: TImageViewer;
    cadSair: TImageViewer;
    ListView1: TListView;
    pContato: TPanel;
    cadContato: TImageViewer;
   // procedure FormShow(Sender: TObject);
    procedure cadUsuariosClick(Sender: TObject);
    procedure cadContatoClick(Sender: TObject);
    procedure FormCreate(Sender: TObject);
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
  Urelatorios, USplash, Uusuarios, Uvendas, UContato;



procedure TFPrincipal.cadContatoClick(Sender: TObject);
begin
          Application.CreateForm(TfContato, fContato);
          FContato.ShowModal;
end;


procedure TFPrincipal.cadSairClick(Sender: TObject);
begin
       Application.Terminate;
end;

procedure TFPrincipal.cadUsuariosClick(Sender: TObject);
begin
          Application.CreateForm(Tfusuario, fusuario);
          Fusuario.ShowModal;
end;

procedure TFPrincipal.FormCreate(Sender: TObject);
begin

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
