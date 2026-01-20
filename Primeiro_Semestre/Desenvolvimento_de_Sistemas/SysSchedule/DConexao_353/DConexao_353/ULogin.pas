unit ULogin;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, Data.DB, MemDS,
  DBAccess, Uni, FMX.StdCtrls, FMX.Edit, FMX.Controls.Presentation;

type
  TFLogin = class(TForm)
    qAux: TUniQuery;
    edtUsuario: TEdit;
    EdtSenha: TEdit;
    procedure btnEntrarClick(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
    Tentativas : Integer;
  end;

var
  FLogin: TFLogin;

implementation
{$R *.fmx}

uses UPrincipal, UModulo;

procedure TFLogin.btnEntrarClick(Sender: TObject);
Var Texto : String; // Declaração de uma variável par o texto da query (SQL)
Begin // Início da Procedure
// Verifica o “usuário” Vazio
If (edtUsuario.Text = '')
Then Begin
ShowMessage ('"Usuário" Inválido!');
edtUsuario.SetFocus; // Manda digitar novamente
Exit;
End;
//Verifica “Senha” vazia
If (edtSenha.Text = '')
Then Begin
ShowMessage ('"Senha" Inválida!');
edtSenha.SetFocus;
Exit;
End;
// Montagem do texto da query (SQL – Consulta)
Texto :=
' SELECT * FROM usuarios ' + //String
'WHERE usuario = ' + QuotedStr (edtUsuario.Text) + //String
'AND senha = ' + QuotedStr (edtSenha.Text); //String
{ Verificar se existe o usuario e a senha no banco
executando a consulta no banco pelo componente qAux
Que retornará com valor maior que 0 se encontrar }
qAux.Close; // Fecha a consulta
qAux.SQL.Clear; // Limpa a Consulta
qAux.SQL.ADD (Texto); // Joga a consulta (sql) na query
qAux.Open; // Executa a consulta
// Verifica se os dados estão corretos
If qAux.Fields[0].AsInteger > 0
Then Begin
// Liberar a entrada no sistema //

// Criar a tela principal aqui e tirar do Source
Application.CreateForm(TFPrincipal, FPrincipal);
// Rode 1 vez para o Delphi colocar o fPrincipal na seção USES **
Fprincipal.Show;
Flogin.Hide; // Esconde o formulário de Login
End
Else Begin
// Não libera a entrada no sistema

// Criar a variável Tentativas como Global***

Inc(Tentativas); //Incrementa em 1 o valor da variável tentativas
If Tentativas < 3
Then Begin
ShowMessage (Format('Tentativa %d de 3',
[Tentativas]));
// Manda digitar novamente
If edtUsuario.CanFocus then edtUsuario.SetFocus;
End
Else Begin
// Esgotou as tentativas
ShowMessage (Format('%da tentativa de acesso',
[Tentativas])
+ #13 + // Nova linha
'Restaure sua senha!');
End;
End;
End;
end.

