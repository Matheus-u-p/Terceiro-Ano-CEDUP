unit MascarasBrasil;
interface
uses      System.RegularExpressions,
          System.SysUtils,
          FMX.Edit;

type      TTipoMascara =
           (tmCPF,
            tmCNPJ,
            tmTelefone,
            tmCEP,
            tmValorMonetario,
            tmPlacaAntiga,
            tmPlacaNova,
            tmSomenteLetras);

procedure AplicarMascaraPorTipo(Edit: TEdit; Tipo: TTipoMascara);
procedure AplicarMascaraPorFormato(Edit: TEdit; const Mascara: string);

implementation

Function AplicarMascaraCustomizada(const Texto, Mascara: string): string;
Var      i, j: Integer;
         Resultado: string;
Begin
         Resultado := '';
         j := 1;

         For i := 1 To Length(Mascara) Do
         Begin
           If (Mascara[i] = '#') or (Mascara[i] = '9')
           Then Begin
               if (j <= Length(Texto)) and (Texto[j] >= '0')
                     and (Texto[j] <= '9')
                  Then Begin
                         Resultado := Resultado + Texto[j];
                         Inc(j);
                       End;
                End
           Else Begin
                  Resultado := Resultado + Mascara[i];
                End;
         end;

        Result := Resultado;
End;

procedure AplicarMascaraPorTipo(Edit: TEdit; Tipo: TTipoMascara);
var       TextoOriginal, SoNumeros, ApenasLetras: string;
          Valor: Double;
          FormatConfig: TFormatSettings;
begin
  TextoOriginal := Edit.Text;

  case Tipo of
    tmCPF:
      begin
        SoNumeros := TRegEx.Replace(TextoOriginal, '\D', '');
        Edit.Text := AplicarMascaraCustomizada(SoNumeros, '###.###.###-##');
      end;

    tmCNPJ:
      begin
        SoNumeros := TRegEx.Replace(TextoOriginal, '\D', '');
        Edit.Text := AplicarMascaraCustomizada(SoNumeros, '##.###.###/####-##');
      end;

    tmTelefone:
      begin
        SoNumeros := TRegEx.Replace(TextoOriginal, '\D', '');
        Edit.Text := AplicarMascaraCustomizada(SoNumeros, '(##) #####-####');
      end;

    tmCEP:
      begin
        SoNumeros := TRegEx.Replace(TextoOriginal, '\D', '');
        Edit.Text := AplicarMascaraCustomizada(SoNumeros, '#####-###');
      end;

    tmValorMonetario:
      begin
        FormatConfig := TFormatSettings.Create;
        FormatConfig.DecimalSeparator := ',';
        FormatConfig.ThousandSeparator := '.';

        SoNumeros := TRegEx.Replace(TextoOriginal, '\D', '');
        if SoNumeros <> '' then
        begin
          Valor := StrToFloatDef(SoNumeros, 0) / 100;
          Edit.Text := FormatFloat('R$ #,##0.00', Valor, FormatConfig);
        end
        else
          Edit.Text := 'R$ 0,00';
      end;

    tmPlacaAntiga:
      begin
        // ABC-1234
        Edit.Text := UpperCase(TRegEx.Replace(TextoOriginal, '[^A-Z0-9]', ''));
        if Length(Edit.Text) >= 7 then
          Edit.Text := Copy(Edit.Text, 1, 3) + '-' + Copy(Edit.Text, 4, 4);
      end;

    tmPlacaNova:
      begin
        // ABC1D23
        Edit.Text := UpperCase(TRegEx.Replace(TextoOriginal, '[^A-Z0-9]', ''));
        if Length(Edit.Text) > 7 then
          Edit.Text := Copy(Edit.Text, 1, 7);
      end;

    tmSomenteLetras:
      begin
        // Remove n˙meros e sÌmbolos, mantendo letras, acentos e espaÁos
        ApenasLetras := TRegEx.Replace(TextoOriginal, '[^a-zA-Z·ÈÌÛ˙¡…Õ”⁄„ı√’‚ÍÓÙ˚¬ Œ‘€‡ËÏÚ˘¿»Ã“ŸÁ«\s]', '');
        Edit.Text := ApenasLetras;
      end;
  end;

  Edit.SelStart := Length(Edit.Text);
end;

procedure AplicarMascaraPorFormato(Edit: TEdit; const Mascara: string);
Var       SoNumeros: string;
Begin
          SoNumeros := TRegEx.Replace(Edit.Text, '\D', ''); // Remove n„o numÈricos
          Edit.Text := AplicarMascaraCustomizada(SoNumeros, Mascara);

          // Ajusta o cursor para o final do texto
          Edit.SelStart := Length(Edit.Text);
End;

End.
