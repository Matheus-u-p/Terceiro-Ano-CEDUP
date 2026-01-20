unit Ufornecedores;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs,
  FMX.ListView.Types, FMX.ListView.Appearances, FMX.ListView.Adapters.Base,
  Data.Bind.Controls, FMX.Edit, FMX.Layouts, Fmx.Bind.Navigator, FMX.ListView,
  FMX.StdCtrls, FMX.ExtCtrls, FMX.Controls.Presentation, Data.DB, MemDS,
  DBAccess, Uni, System.Rtti, System.Bindings.Outputs, Fmx.Bind.Editors,
  Data.Bind.EngExt, Fmx.Bind.DBEngExt, Data.Bind.Components, Data.Bind.DBScope;

type
  Tffornecedores = class(TForm)
    Panel1: TPanel;
    Panel4: TPanel;
    ImageViewer1: TImageViewer;
    ImageViewer2: TImageViewer;
    ImageViewer3: TImageViewer;
    ImageViewer4: TImageViewer;
    ImageViewer5: TImageViewer;
    Panel5: TPanel;
    ImageViewer6: TImageViewer;
    ImageViewer7: TImageViewer;
    ImageViewer8: TImageViewer;
    ImageViewer9: TImageViewer;
    ImageViewer10: TImageViewer;
    ImageViewer11: TImageViewer;
    ImageViewer12: TImageViewer;
    Panel2: TPanel;
    Label1: TLabel;
    ListView1: TListView;
    Label10: TLabel;
    Panel3: TPanel;
    BindNavigator1: TBindNavigator;
    Label2: TLabel;
    Edit1: TEdit;
    Edit2: TEdit;
    Edit3: TEdit;
    Edit4: TEdit;
    Edit5: TEdit;
    Edit6: TEdit;
    Edit7: TEdit;
    Edit8: TEdit;
    Label3: TLabel;
    Label4: TLabel;
    Label5: TLabel;
    Label6: TLabel;
    Label7: TLabel;
    Label8: TLabel;
    Label9: TLabel;
    Label11: TLabel;
    BindSourceDB1: TBindSourceDB;
    BindingsList1: TBindingsList;
    LinkControlToField1: TLinkControlToField;
    LinkControlToField2: TLinkControlToField;
    LinkControlToField3: TLinkControlToField;
    LinkControlToField4: TLinkControlToField;
    LinkControlToField5: TLinkControlToField;
    LinkControlToField6: TLinkControlToField;
    LinkControlToField7: TLinkControlToField;
    LinkControlToField8: TLinkControlToField;
    procedure ImageViewer6Click(Sender: TObject);
    procedure ImageViewer7Click(Sender: TObject);
    procedure ImageViewer9Click(Sender: TObject);
    procedure ImageViewer10Click(Sender: TObject);
    procedure ImageViewer11Click(Sender: TObject);
    procedure ImageViewer8Click(Sender: TObject);
    procedure ImageViewer12Click(Sender: TObject);
    procedure ImageViewer1Click(Sender: TObject);
    procedure ImageViewer2Click(Sender: TObject);
    procedure ImageViewer3Click(Sender: TObject);
    procedure ImageViewer4Click(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  ffornecedores: Tffornecedores;

implementation

{$R *.fmx}

uses UModulo;

procedure Tffornecedores.ImageViewer10Click(Sender: TObject);
begin
umodulo.Modulo.uqFornecedores.Cancel;
end;

procedure Tffornecedores.ImageViewer11Click(Sender: TObject);
begin
umodulo.Modulo.uqFornecedores.Refresh;
end;

procedure Tffornecedores.ImageViewer12Click(Sender: TObject);
begin
       Close;
end;

procedure Tffornecedores.ImageViewer1Click(Sender: TObject);
begin
                  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;

          //umodulo.Modulo.uqFornecedores.First;   // Botão |<
          //umodulo.Modulo.uqFornecedores.Prior; // Botão <
          //umodulo.Modulo.uqFornecedores.Next;  // Botão >
          umodulo.Modulo.uqFornecedores.Last;  // Botão >|
end;

procedure Tffornecedores.ImageViewer2Click(Sender: TObject);
begin
                       // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;

          //umodulo.Modulo.uqFornecedores.First;   // Botão |<
          umodulo.Modulo.uqFornecedores.Prior; // Botão <
          //umodulo.Modulo.uqFornecedores.Next;  // Botão >
          //umodulo.Modulo.uqFornecedores.Last;  // Botão >|
end;

procedure Tffornecedores.ImageViewer3Click(Sender: TObject);
begin
                  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;

          //umodulo.Modulo.uqFornecedores.First;   // Botão |<
          //umodulo.Modulo.uqFornecedores.Prior; // Botão <
          umodulo.Modulo.uqFornecedores.Next;  // Botão >
          //umodulo.Modulo.uqFornecedores.Last;  // Botão >|
end;

procedure Tffornecedores.ImageViewer4Click(Sender: TObject);
begin
                  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;

          umodulo.Modulo.uqFornecedores.First;   // Botão |<
          //umodulo.Modulo.uqFornecedores.Prior; // Botão <
          //umodulo.Modulo.uqFornecedores.Next;  // Botão >
          //umodulo.Modulo.uqFornecedores.Last;  // Botão >|
end;

procedure Tffornecedores.ImageViewer6Click(Sender: TObject);
begin
 // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;


umodulo.Modulo.uqFornecedores.Insert;
end;

procedure Tffornecedores.ImageViewer7Click(Sender: TObject);
begin
    // Verificar se a tabela está em Inserção ou Edição
          if ( umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!' + CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          // Perguntar antes
          If MessageDlg('Deletar Registro?', TMsgDlgType.MTConfirmation,
                         [TMsgDlgBtn.MBYes, TMsgDlgBtn.MBNO],0)
                         = MRYes
             Then Begin
                    umodulo.Modulo.uqFornecedores.Delete;   // Excluindo registro
                    ShowMessage ('Excluído com Sucesso!');
                    { Atenção: Atualmente não se deleta registros das tabelas, apenas utilizamos um campo
                      que irá definir o status do registro (Flag). Este Flag (Bandeira) pode ter os seguintes valores
                      para controle (Exemplo):
                      'A' - Ativo
                      'I' - Inativo (no caso, deletado)
                      'C' - Cancelado por algum motivo
                      'S' - Suspenso por algum motivo
                      ...
                      Isso evita que a informação que estiver neste resgistro não seja perdida, pois podemos
                      alterar o Status deste registro a qualquer instante

                      Então substituiremos o comando: uqTABELA.Delete para o seguinte:
                      Modulo.uqTABELA.Edit;              // Edita a tabela
                      Modulo.uqTabelaCAMPO.Value := 'X'; // Novo valor
                      Modulo.uqTabela.Post;              // Grava dados na tabela
                    }
                  End
             Else ShowMessage ('Não Excluído!');
          // Arrumar para não deletar - Desativar

end;

procedure Tffornecedores.ImageViewer8Click(Sender: TObject);
begin
          // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;

         umodulo.Modulo.uqFornecedores.Edit;


end;

procedure Tffornecedores.ImageViewer9Click(Sender: TObject);
begin
{ Criticas antes de salvar
            - Verificar se todas as informações estão presentes,
              ou seja, se os edts (Edits) não estão vazios,
              principalmente os obrigatórios (Not Null)
          }

          // Verificar se a tabela está em Inserção ou Edição
          If (umodulo.Modulo.uqFornecedores.State) in [dsInsert, dsEdit]
             Then Begin
                 umodulo.Modulo.uqFornecedores.Post; // metodo para gravar
                    ShowMessage ('Dados gravados com sucesso!');
                    Exit;
                  End;
          ShowMessage ('Tabela não está em Edição ou Inserção!'
                        + CHR(13)+
                       'Gravação Cancelada!');

end;

end.
