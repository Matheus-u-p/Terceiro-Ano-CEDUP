unit Unit1;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.StdCtrls,
  FMX.Edit, FMX.Controls.Presentation;

type
  TForm1 = class(TForm)
    Label1: TLabel;
    Label2: TLabel;
    Label3: TLabel;
    Label4: TLabel;
    Label5: TLabel;
    Label6: TLabel;
    Label7: TLabel;
    edtSalario: TEdit;
    edtNome: TEdit;
    edtEndereco: TEdit;
    edtCep: TEdit;
    edtCpf: TEdit;
    edtCnpj: TEdit;
    edtTelefone: TEdit;
    cbRock: TCheckBox;
    cbMpb: TCheckBox;
    cbGospel: TCheckBox;
    cbEcletico: TCheckBox;
    btnVerifica: TButton;
    rbMp3: TRadioButton;
    rbWav: TRadioButton;
    rbAac: TRadioButton;
    gbBebidas: TGroupBox;
    gbTam: TGroupBox;
    rbAgua: TRadioButton;
    rbPepsi: TRadioButton;
    rbCoca: TRadioButton;
    rbLata: TRadioButton;
    rb600: TRadioButton;
    rb990: TRadioButton;
    btnCpf: TButton;
    Label8: TLabel;
    Label9: TLabel;
    Label10: TLabel;
    edtPAntiga: TEdit;
    Label11: TLabel;
    Label12: TLabel;
    edtPNova: TEdit;
    rbGuarana: TRadioButton;
    rbSuco: TRadioButton;
    rbCerveja: TRadioButton;
    rbVinho: TRadioButton;
    rb2lts: TRadioButton;
    rb1lt: TRadioButton;
    rb15lts: TRadioButton;
    btnCnpj: TButton;
    procedure edtSalarioChangeTracking(Sender: TObject);
    procedure edtCpfChangeTracking(Sender: TObject);
    procedure edtCepChangeTracking(Sender: TObject);
    procedure edtCnpjChangeTracking(Sender: TObject);
    procedure edtTelefoneChangeTracking(Sender: TObject);
    procedure edtNomeChangeTracking(Sender: TObject);
    procedure edtPAntigaChangeTracking(Sender: TObject);
    procedure edtPNovaChangeTracking(Sender: TObject);
    procedure btnVerificaClick(Sender: TObject);
    procedure cbRockClick(Sender: TObject);
    procedure btnCpfClick(Sender: TObject);
    procedure btnCnpjClick(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  Form1: TForm1;

implementation

{$R *.fmx}
USES MascarasBrasil, System.RegularExpressions;

Function IsCpf(CPF: String) : Boolean;
Var      SoNumeros: string;
         Num, Code: Integer;
         I, Soma, Resto: Integer;
         Dig10, Dig11: Integer;
Begin
  Result := False;

  SoNumeros := TRegEx.Replace(CPF, '\D', '');
  Soma := 0;

  for I := 1 To 9 Do
      Soma := Soma + StrToInt(SoNumeros[I]) * (11 - I);
  Resto := (Soma * 10) MOD 11;
  if Resto = 10 then Resto := 0;
  Dig10 := Resto;

  Soma := 0;
  for I := 1 To 10 Do
      Soma := Soma + StrToInt(SoNumeros[I]) * (12 - I);
    Resto := (Soma * 10) MOD 11;
  if Resto = 10 then Resto := 0;
  Dig11 := Resto;

  Result := (Dig10 = StrToInt(SoNumeros[10])) and
            (Dig11 = StrToInt(SoNumeros[11]));
    
End;



{==================================================}
{=-=-=-=| Função para Validar o CNPJ}
Function IsCNPJ(CNPJ: String) : Boolean;
Const    Pesos1: array[1..12] of Integer = (5,4,3,2,9,8,7,6,5,4,3,2);
         Pesos2: array[1..13] of Integer = (6,5,4,3,2,9,8,7,6,5,4,3,2);
Var      SoNumeros: string;
         I, Soma, Resto: Integer;
         Dig1, Dig2: Integer;
Begin
         Result := False;
         SoNumeros := TRegEx.Replace(Cnpj, '\D', '');

         If (Length(SoNumeros) <> 14) or
            (SoNumeros = StringOfChar(SoNumeros[1], 14))
            Then Exit;

         Soma := 0;
         For i := 1 To 12 Do
         Soma := Soma + StrToInt(SoNumeros[I]) * Pesos1[I];
         Resto := Soma mod 11;
         If Resto < 2
            Then Dig1 := 0
            Else Dig1 := 11 - Resto;

         Soma := 0;
         For I := 1 To 13 Do
             Soma := Soma + StrToInt(SoNumeros[I]) * Pesos2[I];
         Resto := Soma mod 11;
         If Resto < 2
            Then Dig2 := 0
            Else Dig2 := 11 - Resto;

         Result := (Dig1 = StrToInt(SoNumeros[13])) and
                   (Dig2 = StrToInt(SoNumeros[14]));




End;



procedure TForm1.btnCnpjClick(Sender: TObject);
begin
         if IsCNPJ (edtCNPJ.text)
         then ShowMessage('CNPJ válido')
         else ShowMessage('CNPJ válido');
end;

procedure TForm1.btnCpfClick(Sender: TObject);
begin
         if IsCpf (edtCPF.text)
         then ShowMessage('CPF válido')
         else ShowMessage('CPF válido');
end;

procedure TForm1.btnVerificaClick(Sender: TObject);
begin
          if cbRock.IsChecked
               then ShowMessage ('Legal! Rock é SUPER!')
               else ShowMessage ('Que pena, não escolher ROCK!')
end;

procedure TForm1.cbRockClick(Sender: TObject);
begin
          if not cbRock.IsChecked
               then ShowMessage ('Legal! Rock é SUPER!')
               else ShowMessage ('Que pena, não escolher ROCK!')
end;

procedure TForm1.edtCepChangeTracking(Sender: TObject);
begin
               AplicarMascaraPorTipo(TEdit(Sender), tmCEP);
end;

procedure TForm1.edtCnpjChangeTracking(Sender: TObject);
begin
              AplicarMascaraPorTipo(TEdit(Sender), tmCNPJ);
end;

procedure TForm1.edtCpfChangeTracking(Sender: TObject);
begin
        AplicarMascaraPorTipo(TEdit(Sender), tmCPF);
end;

procedure TForm1.edtNomeChangeTracking(Sender: TObject);
begin
             AplicarMascaraPorTipo(TEdit(Sender), tmSomenteLetras);
end;

procedure TForm1.edtPAntigaChangeTracking(Sender: TObject);
begin
             AplicarMascaraPorTipo(TEdit(Sender), tmPlacaAntiga);
end;

procedure TForm1.edtPNovaChangeTracking(Sender: TObject);
begin
                       AplicarMascaraPorTipo(TEdit(Sender), tmPlacaNova);
end;

procedure TForm1.edtSalarioChangeTracking(Sender: TObject);
begin
    //mascara para formato de valor monetario - salario
    AplicarMascaraPorTipo(TEdit(Sender), tmValorMonetario);
end;

procedure TForm1.edtTelefoneChangeTracking(Sender: TObject);
begin
        AplicarMascaraPorTipo(TEdit(Sender), tmTelefone);
end;

end.









