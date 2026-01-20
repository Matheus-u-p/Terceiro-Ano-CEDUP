unit USplash;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.StdCtrls,
  FMX.Controls.Presentation, FMX.Layouts, FMX.ExtCtrls;

type
  TFSplash = class(TForm)
    Tempo: TTimer;
    txt_Contagem: TLabel;
    txt_Titulo: TLabel;
    Progresso: TProgressBar;
    Logo: TImageViewer;
    procedure TempoTimer(Sender: TObject);
    procedure FormActivate(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  FSplash: TFSplash;

implementation

{$R *.fmx}

uses ULogin;

procedure TFSplash.FormActivate(Sender: TObject);
begin
Tempo.Enabled := True;
end;

procedure TFSplash.TempoTimer(Sender: TObject);
begin
// Verifica se chegou a 100
If Progresso.Value = 100
then Begin
Tempo.Enabled := False; // Fecha o relogio
Fsplash.Hide; // Esconde a telas splash
{ Carrega a tela principal (se não tiver tela de login)
FPrincipal.ShowModal;
}
// Carrega a tela de login (Se tiver controle de login)

Flogin.ShowModal;
{ Se não criou a tela de login, substitua pela fPrincipal
Conforme especificado acima }
Fsplash.ReleaseForm; // Libera a tela Splah
Fsplash.Close; // Fecha a tela splash
End;
Progresso.Value := Progresso.Value + 1; // Vai contando
// Mostra quantide percorrida
txt_contagem.Text := 'Aguarde. Carregando ... '
+ Progresso.Value.ToString + '%';
end;

end.
